<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\DokumenKaryawan;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class UpdateKaryawan extends Controller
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

public function updateKaryawan(Request $request)
{
    $id = $request->route('id');
    $karyawan = Karyawan::findOrFail($id);

    $request->validate([
        'office_id' => 'required|string|exists:office,id',
        'jam_kerja_id' => 'required|integer|exists:jam_kerja,id',
        'nama_karyawan' => 'required|string|max:60',
        'no_hp' => 'nullable|string|max:15',
        'manager' => 'nullable|string|max:16',
        'email' => 'nullable|email|max:50',
        'tgl_lahir' => 'required|date',
        'tmp_lahir' => 'required|string|max:50',
        'jk' => 'nullable|in:L,P',
        'pendidikan_terkhir' => 'required|in:' . implode(',', self::PENDIDIKAN_TERAKHIR_OPTIONS),
        'status' => 'required|in:Aktif,Resign,Cuti',
        'foto' => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
        'alamat' => 'required|string',
        'jabatan_id' => 'required|integer|exists:jabatan,id',

        // Validasi dokumen
        'dokumen.cv' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'dokumen.ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'dokumen.ktp' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'dokumen.skck' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
    ]);

    // === LOGIKA FOTO (tetap sama seperti kode kamu) ===
    $imagePath = $karyawan->foto;
    if ($request->hasFile('foto')) {
        if ($imagePath && file_exists(storage_path('app/public/images/karyawan/' . basename($imagePath)))) {
            unlink(storage_path('app/public/images/karyawan/' . basename($imagePath)));
        }
        $foto = $request->file('foto');
        $fotoName = time() . '_' . uniqid() . '.webp';
        $fullPath = storage_path('app/public/images/karyawan/' . $fotoName);
        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }
        $ext = strtolower($foto->getClientOriginalExtension());
        switch ($ext) {
            case 'jpg':
            case 'jpeg':
                $image = imagecreatefromjpeg($foto->getPathname());
                break;
            case 'png':
                $image = imagecreatefrompng($foto->getPathname());
                $bg = imagecreatetruecolor(imagesx($image), imagesy($image));
                $white = imagecolorallocate($bg, 255, 255, 255);
                imagefill($bg, 0, 0, $white);
                imagecopy($bg, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
                imagedestroy($image);
                $image = $bg;
                break;
            case 'gif':
                $image = imagecreatefromgif($foto->getPathname());
                break;
            default:
                return back()->withErrors(['foto' => 'Format gambar tidak didukung']);
        }
        if (!imagewebp($image, $fullPath, 80)) {
            imagedestroy($image);
            return back()->withErrors(['foto' => 'Gagal mengkonversi gambar ke WebP']);
        }
        imagedestroy($image);
        $imagePath = 'storage/images/karyawan/' . $fotoName;
    }

    // === UPDATE DATA KARYAWAN ===
    $karyawan->update([
        'office_id' => $request->input('office_id'),
        'jam_kerja_id' => $request->input('jam_kerja_id'),
        'nama_karyawan' => $request->input('nama_karyawan'),
        'no_hp' => $request->input('no_hp'),
        'manager' => $request->input('manager'),
        'email' => $request->input('email'),
        'tgl_lahir' => $request->input('tgl_lahir'),
        'tmp_lahir' => $request->input('tmp_lahir'),
        'jk' => $request->input('jk'),
        'pendidikan_terkhir' => $request->input('pendidikan_terkhir'),
        'status' => $request->input('status'),
        'alamat' => $request->input('alamat'),
        'jabatan_id' => $request->input('jabatan_id'),
        'foto' => $imagePath,
    ]);

// === UPDATE DOKUMEN KARYAWAN ===
if ($request->has('dokumen')) {
    foreach ($request->file('dokumen', []) as $namaDokumen => $file) {
        if ($file) {
            // cek apakah dokumen lama sudah ada
            $dokumen = DokumenKaryawan::where('karyawan_id', $karyawan->id)
                ->where('nama_dokumen', $namaDokumen)
                ->first();

            if ($dokumen) {
                // hapus file lama di storage
                if ($dokumen->file && Storage::disk('public')->exists($dokumen->file)) {
                    Storage::disk('public')->delete($dokumen->file);
                }
            } else {
                $dokumen = new DokumenKaryawan([
                    'karyawan_id' => $karyawan->id,
                    'nama_dokumen' => $namaDokumen,
                ]);
            }

            // simpan file baru ke folder storage/app/public/dokumen_karyawan/{id}
            $path = $file->store("dokumen_karyawan/{$karyawan->id}", 'public');

            // simpan path RELATIF (tanpa 'storage/')
            $dokumen->file = 'storage/' . $path;
            $dokumen->save();
        }
    }
}



    Alert::success("Success", "Data Berhasil Diperbarui")
        ->timerProgressBar()
        ->autoClose(1000);

    return redirect()->route('all-employee')->with('success', 'Data karyawan berhasil diperbarui!');
}




    public function updateKaryawanApi(Request $request)
{
    try {
        $id = auth()->user()->id;

        // Cari karyawan
        $karyawan = Karyawan::where('user_id', $id)->first() ?? Karyawan::find($id);
        if (!$karyawan) {
            return response()->json([
                'status' => false,
                'message' => 'Data Karyawan tidak ditemukan.',
            ], 404);
        }

        // Simpan data sebelum update
        $dataSebelum = $karyawan->toArray();

        // Validasi
        $request->validate([
            'office_id' => 'nullable|string|exists:office,id',
            'jam_kerja_id' => 'sometimes|nullable|integer|exists:jam_kerja,id',
            'nama_karyawan' => 'sometimes|required|string|max:60',
            'no_hp' => 'nullable|string|max:15',
            'manager' => 'nullable|string|max:16',
            'email' => 'nullable|email|max:50',
            'tgl_lahir' => 'sometimes|nullable|date',
            'tmp_lahir' => 'sometimes|nullable|string|max:50',
            'jk' => 'nullable|in:L,P',
            'pendidikan_terkhir' => 'sometimes|nullable|in:' . implode(',', self::PENDIDIKAN_TERAKHIR_OPTIONS),
            'status' => 'sometimes|nullable|in:Aktif,Resign,Cuti',
            'foto' => 'nullable|image|max:2048|mimes:jpg,jpeg,png,gif',
            'alamat' => 'sometimes|nullable|string',
            'jabatan_id' => 'sometimes|nullable|integer|exists:jabatan,id',
        ]);

        // Handle foto
        $imagePath = $karyawan->foto;
        if ($request->hasFile('foto')) {
            // hapus foto lama jika ada
            if ($imagePath && file_exists(public_path($imagePath))) {
                @unlink(public_path($imagePath));
            }

            $foto = $request->file('foto');
            $fotoName = time() . '_' . uniqid() . '.webp';
            $fullPath = storage_path('app/public/images/karyawan/' . $fotoName);

            if (!file_exists(dirname($fullPath))) {
                mkdir(dirname($fullPath), 0755, true);
            }

            // convert ke webp
            $ext = strtolower($foto->getClientOriginalExtension());
            switch ($ext) {
                case 'jpg':
                case 'jpeg':
                    $image = imagecreatefromjpeg($foto->getPathname());
                    break;
                case 'png':
                    $image = imagecreatefrompng($foto->getPathname());
                    $bg = imagecreatetruecolor(imagesx($image), imagesy($image));
                    $white = imagecolorallocate($bg, 255, 255, 255);
                    imagefill($bg, 0, 0, $white);
                    imagecopy($bg, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
                    imagedestroy($image);
                    $image = $bg;
                    break;
                case 'gif':
                    $image = imagecreatefromgif($foto->getPathname());
                    break;
                default:
                    return response()->json([
                        'status' => false,
                        'message' => 'Format gambar tidak didukung'
                    ], 422);
            }

            if (!imagewebp($image, $fullPath, 80)) {
                imagedestroy($image);
                return response()->json([
                    'status' => false,
                    'message' => 'Gagal mengkonversi gambar ke WebP'
                ], 500);
            }

            imagedestroy($image);

            $imagePath = 'storage/images/karyawan/' . $fotoName;
        }

        // Update field
        $karyawan->fill($request->except('foto'));
        $karyawan->foto = $imagePath;
        $karyawan->save();

        return response()->json([
            'status' => true,
            'message' => 'Data Karyawan berhasil diperbarui!',
            'data' => $karyawan->fresh(),
            'data_sebelum' => $dataSebelum,
            'request_data' => $request->all()
        ], 200);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'status' => false,
            'message' => 'Validation Error',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Terjadi kesalahan saat memperbarui data karyawan.',
            'error' => env('APP_DEBUG') ? $e->getMessage() : 'Internal Server Error'
        ], 500);
    }
}

}
