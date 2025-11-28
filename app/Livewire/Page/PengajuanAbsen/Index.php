<?php

namespace App\Livewire\Page\PengajuanAbsen;

use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\RekapAbsen;
use DeepCopy\Filter\Filter;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Request;
use Livewire\Component;
use Livewire\WithPagination;

use function Termwind\parse;

class Index extends Component
{
    use WithPagination;
    // ini untuk data modal pengajuan
    public 
        $idKaryawan, $name, $nip, $jabatan, $divisi, 
        $jenisPengajuan, $tanggal, $keterangan, $alasan, $status;
    public $idHari, $statusLive;
    // show modal
    public $showModal = false, $showFilter = false;

    // filter
    public $search;
    public $fromDate;
    public $toDate;
    public $karyawan_id = [];
    public $status_filter;
    public $rentang_waktu;

    // untuk menyimapan data sementara sebelum di filter
    public $filter_temp = [
    'rentang_waktu' => 'hari_ini',
    
    ];
    
    public function filterSubmit(){
        $this->rentang_waktu = $this->filter_temp['rentang_waktu'];
        $this->showFilter = false;
    }

    public function setIdKaryawan($id_hari, $id_karyawan){
        $this->showModal = true;
        $this->idHari = $id_hari;
        $pengajuan = Absensi::find($id_hari);
        $this->jenisPengajuan = $pengajuan->kategoriAbsensi->nama;
        $this->keterangan = $pengajuan->keterangan;
        $this->status = $pengajuan->status;
        $this->alasan = $pengajuan->alasan_ditolak;
        $this->tanggal = Carbon::parse($pengajuan->tanggal)->format('d-m-y');
        
        $karyawan = Karyawan::find($id_karyawan);
        $this->name = $karyawan->nama_karyawan;
        $this->nip = $karyawan->nip;
        $this->jabatan = $karyawan->jabatan->nama_jabatan;
        $this->divisi = $karyawan->jabatan->divisi->nama_divisi;
    }

    public function updateStatus()
{
    $absensi = Absensi::find($this->idHari);

    if (!$absensi) {
        return; // kalau data tidak ketemu, stop aja
    }

    $absensi->status = $this->statusLive;
    $absensi->alasan_ditolak = $this->alasan;
    $absensi->save();

    // Cek apakah status yang baru diubah adalah "Disetujui"
    if ($absensi->status === 'Disetujui') {
        // Cek dulu biar gak double insert kalau sudah pernah ada rekap untuk absensi ini
        $sudahAda = RekapAbsen::where('karyawan_id', $absensi->karyawan_id)
            ->where('tanggal', $absensi->tanggal)
            ->where('kategori_absensi_id', $absensi->kategori_absensi_id)
            ->exists();

        if (!$sudahAda) {
            RekapAbsen::create([
                'karyawan_id' => $absensi->karyawan_id,
                'tanggal' => $absensi->tanggal,
                'kategori_absensi_id' => $absensi->kategori_absensi_id,
            ]);
        }
    }

    $this->showModal = false;
}

    // Function untuk API route
    public function apiUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'id' => 'required|exists:karyawans,id',
            'status' => 'required|in:Disetujui,Ditolak,Pending',
            'alasan_ditolak' => 'nullable|string',
        ]);

        $absensi = Absensi::where('tanggal', $validated['tanggal'])
            ->where('karyawan_id', $validated['id'])
            ->first();

        if (!$absensi) {
            return response()->json([
                'status' => "Not Found",
                'message' => 'Data Pengajuan Absen tidak ditemukan',
            ], 404);
        }

        $absensi->status = $validated['status'];
        $absensi->alasan_ditolak = $validated['alasan_ditolak'];
        $absensi->save();

        // Cek apakah status yang baru diubah adalah "Disetujui"
        // if ($absensi->status === 'Disetujui') {
        //     // Cek dulu biar gak double insert kalau sudah pernah ada rekap untuk absensi ini
        //     $sudahAda = RekapAbsen::where('karyawan_id', $absensi->karyawan_id)
        //         ->where('tanggal', $absensi->tanggal)
        //         ->where('kategori_absensi_id', $absensi->kategori_absensi_id)
        //         ->exists();

        //     if (!$sudahAda) {
        //         RekapAbsen::create([
        //             'karyawan_id' => $absensi->karyawan_id,
        //             'tanggal' => $absensi->tanggal,
        //             'kategori_absensi_id' => $absensi->kategori_absensi_id,
        //         ]);
        //     }
        // }
        return response()->json([
            'status' => "Success",
            'message' => 'Data Pengajuan Absen berhasil diupdate',
            'data' => $absensi
        ], 200);
    }   
    

    
    
    public function render()
    {
        $karyawan = Karyawan::all();
        
        $query = Absensi::query();
        
        $query->when($this->karyawan_id, function ($q) {
            $q->whereIn('karyawan_id', $this->karyawan_id);
        });

        $query->when($this->status_filter, function ($q) {
                $q->where('status', $this->status_filter);
            });
        
        if($this->filter_temp['rentang_waktu'] == 'rentang'){

            $query->when($this->fromDate && $this->toDate, function ($q) {
                $q->whereBetween('tanggal', [$this->fromDate, $this->toDate]);
            });
        } else{
            $this->fromDate = null;
            $this->toDate = null;
        }
        

        switch ($this->rentang_waktu ?? 'hari_ini') {
            case 'hari_ini':
                $query->whereDate('tanggal', now()->toDateString());
                break;

            case '7':
                $query->where('tanggal', '>=', now()->subDays(7));
                break;
            case 'bulan_ini':
                $query->whereMonth('tanggal', now()->month)->whereYear('tanggal', now()->year);
                break;
            case 'bulan_lalu':
                $query->whereMonth('tanggal', now()->subMonth()->month)->whereYear('tanggal', now()->year);
                break;

            case 'tahun_ini':
                $query->whereYear('tanggal', now()->year);
                break;

            case 'kemarin':
                $query->whereDate('tanggal', now()->subDay()->toDateString());
                break;
        }
    
        
        $data = $query->paginate(10);
        return view('livewire.page.pengajuan-absen.index', [
            'dataAbsensi' => $data,
            'dataKaryawan' => $karyawan,
        ]);
    }
}
