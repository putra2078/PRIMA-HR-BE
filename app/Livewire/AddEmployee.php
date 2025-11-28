<?php

namespace App\Livewire;

use App\Models\DokumenKaryawan;
use App\Models\Jabatan;
use App\Models\JamKerja;
use App\Models\JamKerjaKaryawan;
use App\Models\Karyawan;
use App\Models\Office;
use App\Models\Users;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Validator as ValidationValidator;

class AddEmployee extends Component
{
    public const PENDIDIKAN_TERAKHIR_OPTIONS = [
        'SD/MI',
        'SMP/MTs',
        'SMA/SMK/MA',
        'D1/Diploma 1',
        'D2/Diploma 2',
        'D3/Diploma 3',
        'S1/Sarjana',
        'S2/Magister',
        'S3/Doktor',
    ];

    public function createKaryawan(Request $request)
{
    $request->validate([
        'nip' => 'required|unique:karyawan,nip',
        'jam_kerja_id' => 'required|string',
        'office_id' => 'required|string|exists:office,id',
        'nama_karyawan' => 'required|string|max:60',
        'tmp_lahir' => 'required|string|max:50',
        'tgl_lahir' => 'required|date',
        'tgl_masuk' => 'nullable|date',
        'jk' => 'required|in:L,P',
        'foto' => 'nullable|image|max:5120|mimes:jpg,jpeg,png',
        'email' => 'nullable|email|max:50',
        'no_hp' => 'nullable|string|max:15',
        'manager' => 'nullable|string|max:16',
        'jabatan_id' => 'required|exists:jabatan,id',
        'alamat' => 'nullable|string',
        'status' => 'required|in:Aktif,Resign,Cuti',
        'pendidikan_terkhir' => 'required|in:' . implode(',', self::PENDIDIKAN_TERAKHIR_OPTIONS),

        // Validasi dokumen
        'dokumen.cv' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'dokumen.ijazah' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'dokumen.ktp' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'dokumen.skck' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
    ]);

    // Upload foto profil
    $imagePath = null;
    if ($request->hasFile('foto')) {
        $image = $request->file('foto');
        $imageName = time() . '_' . uniqid() . '.webp';
        $image->move(storage_path('app/public/images/karyawan'), $imageName);
        $imagePath = 'storage/images/karyawan/' . $imageName;
    }

    $createdDate   = Carbon::now();
    $tanggal_lahir = Carbon::parse($request['tgl_lahir']);

    // Buat user dulu
    $user = Users::create([
        'name' => $request->input('nama_karyawan'),
        'username' => $request->input('nip'), // nanti update nip
        'password' => Hash::make('karyawan123'),
    ]);

    $userId = $user->id;
    $adminId = 1;

    // Buat karyawan
    $karyawan = Karyawan::create([
        'nip' => $request->input('nip'),
        'user_id' => $userId,
        'office_id' => $request->input('office_id'),
        'jam_kerja_id' => $request->input('jam_kerja_id'),
        'nama_karyawan' => $request->input('nama_karyawan'),
        'tmp_lahir' => $request->input('tmp_lahir'),
        'tgl_lahir' => $tanggal_lahir,
        'tgl_masuk' => $createdDate,
        'jk' => $request->input('jk'),
        'foto' => $imagePath,
        'email' => $request->input('email'),
        'no_hp' => $request->input('no_hp'),
        'manager' => $request->input('manager'),
        'jabatan_id' => $request->input('jabatan_id'),
        'alamat' => $request->input('alamat'),
        'status' => $request->input('status'),
        'created_by' => $adminId,
        'pendidikan_terkhir' => $request->input('pendidikan_terkhir'),
    ]);

// Upload dokumen karyawan
if ($request->has('dokumen')) {
    foreach ($request->file('dokumen') as $namaDokumen => $file) {
        if ($file) {
            // simpan file ke folder storage/app/public/dokumen_karyawan/{id}
            $path = $file->store("dokumen_karyawan/{$karyawan->id}", 'public');

            // simpan path relatif ke DB (contoh: dokumen_karyawan/5/abc.pdf)
            DokumenKaryawan::create([
                'karyawan_id'  => $karyawan->id,
                'nama_dokumen' => 'storage/' . $namaDokumen,
                'file'         => $path,
            ]);
        }
    }
}


    Alert::success("Success", "Data Berhasil Ditambahkan")
        ->timerProgressBar()
        ->autoClose(1000);

    return redirect()->route('all-employee');
}




    public function render()
    {
        $listJamKerja = JamKerja::all();
        $listJabatan = Jabatan::all();
        $listEmployee = Karyawan::all();
        $listOffice = Office::all();
        return view('livewire.add-employee', compact('listJabatan', 'listJamKerja', 'listEmployee', 'listOffice'));
    }
    public $autoGenerateNip = false;
    public ?string $nip = null;

    public function updatedAutoGenerateNip($value)
    {
        if ($value) {
            $this->nip = $this->generateNip();
        } else {
            $this->nip = ''; // reset biar bisa input manual
        }
    }

    // public function generateNip(): string
    // {
    //     $prefix = now()->format('Ym'); // contoh: 202509

    //     // Cari nip terakhir berdasarkan angka (bukan string)
    //     $lastNip = Karyawan::where('nip', 'like', "{$prefix}%")
    //         ->orderByRaw('CAST(nip AS UNSIGNED) DESC')
    //         ->value('nip');

    //     if ($lastNip) {
    //         // Ambil 3 digit terakhir
    //         $lastIncrement = (int) substr($lastNip, -3);
    //         $nextIncrement = str_pad($lastIncrement + 1, 3, '0', STR_PAD_LEFT);
    //     } else {
    //         $nextIncrement = '001'; // harus 3 digit biar konsisten
    //     }

    //     return "{$prefix}{$nextIncrement}";
    // }

    public function generateNip(): string
    {
        $prefix = now()->format('Ym'); // contoh: 202406

        // Ambil nip terakhir yang sesuai prefix, urutkan dari terbesar
        $lastNip = Karyawan::where('nip', 'like', "{$prefix}%")
            ->orderByRaw('CAST(RIGHT(nip, 3) AS UNSIGNED) DESC')
            ->value('nip');

        if ($lastNip) {
            $lastIncrement = (int) substr($lastNip, -2);
            $nextIncrement = str_pad($lastIncrement + 1, 2, '0', STR_PAD_LEFT);
        } else {
            $nextIncrement = '01';
        }

        return "{$prefix}{$nextIncrement}";
    }

    public function save()
    {
        $this->validate([
            'nip' => 'required|unique:karyawans,nip',
        ]);

        Karyawan::create([
            'nip' => $this->nip,
        ]);

        session()->flash('success', 'Karyawan berhasil ditambahkan!');
        $this->reset(['generateNip', 'nip']);
    }



    public function createKaryawanApi(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nip' => 'required|unique:karyawan,nip',
                'jam_kerja_id' => 'required|string',
                'nama_karyawan' => 'required|string|max:60',
                'tmp_lahir' => 'required|string|max:50',
                'tgl_lahir' => 'required|date',
                'tgl_masuk' => 'nullable|date',
                'jk' => 'required|in:L,P',
                'foto' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
                'email' => 'nullable|email|max:50',
                'no_hp' => 'nullable|string|max:15',
                'manager' => 'nullable|string|max:16',
                'jabatan_id' => 'required|exists:jabatan,id',
                'alamat' => 'nullable|string',
                'status' => 'required|in:Aktif,Resign,Cuti',
                'pendidikan_terkhir' => 'required|in:' . implode(',', self::PENDIDIKAN_TERAKHIR_OPTIONS),
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $imagePath = null;
            if ($request->hasFile('foto')) {
                $image = $request->file('foto');
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images'), $imageName);
                $imagePath = 'images/' . $imageName;
            }

            $createdDate = $request->input('tgl_masuk') ?? Carbon::now()->toDateTimeString();

            // Buat user baru
            $user = Users::create([
                'name' => $request->input('nama_karyawan'),
                'username' => $request->input('nip'),
                'password' => Hash::make('karyawan123'), // hash password bro, biar aman!
            ]);

            // Buat karyawan baru
            $karyawan = Karyawan::create([
                'nip' => $request->input('nip'),
                'user_id' => $user->id,
                'jam_kerja_id' => $request->input('jam_kerja_id'),
                'nama_karyawan' => $request->input('nama_karyawan'),
                'tmp_lahir' => $request->input('tmp_lahir'),
                'tgl_lahir' => $request->input('tgl_lahir'),
                'tgl_masuk' => $createdDate,
                'jk' => $request->input('jk'),
                'foto' => $imagePath,
                'email' => $request->input('email'),
                'no_hp' => $request->input('no_hp'),
                'manager' => $request->input('manager'),
                'jabatan_id' => $request->input('jabatan_id'),
                'alamat' => $request->input('alamat'),
                'status' => $request->input('status'),
                'created_by' => 1, // fallback ke admin default ID 1 kalau belum login
                'pendidikan_terkhir' => $request->input('pendidikan_terkhir'),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Karyawan berhasil dibuat!',
                'data' => $karyawan
            ], 201); // 201: Created
        } catch (ValidationException $error) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal.',
                'errors' => $error->errors()
            ], 422);
        }
    }
}
