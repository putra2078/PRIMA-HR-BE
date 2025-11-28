<?php

namespace App\Livewire\Page\PengajuanLembur;

use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\Lembur;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
   use WithPagination;
    // ini untuk data modal pengajuan
    public 
        $idKaryawan, $name, $nip, $jabatan, $divisi, 
        $tanggal_masuk, $tanggal_keluar, $waktu_masuk, $waktu_keluar, $durasiLembur,$keterangan, $alasan;
    public $idHari, $status, $statusLive;
    // show modal
    public $showModal = false, $showFilter = false;
    // filter
    public $search;
    public $karyawan_id = [], $fromDate , $toDate, $status_filter, $rentang_waktu;
    public $filter_temp = [
        'rentang_waktu' => '',
    ];  

    // public function mount(){
    //     dd([
    //         'all data' => Lembur::all()->toArray(),
    //         'latest data' => Lembur::latest()->first()
    //     ]);
    // }
    public function filterSubmit(){
        
        $this->rentang_waktu = $this->filter_temp['rentang_waktu'];
        $this->showFilter = false;
    }

    public function setIdKaryawan($id_hari, $id_karyawan){
        $this->showModal = true;
        $this->idHari = $id_hari;
        $pengajuan = Lembur::find($id_hari);
        $this->keterangan = $pengajuan->keterangan;
        $this->status = $pengajuan->status;
        $this->alasan = $pengajuan->alasan_ditolak;
        
        $this->tanggal_masuk = $pengajuan->tanggal;
        $this->tanggal_keluar = $pengajuan->tanggal_keluar;
        $this->waktu_masuk = $pengajuan->jam_masuk;
        $this->waktu_keluar = $pengajuan->jam_keluar;
        

        // durasi lembur
        // Gabungkan tanggal dan waktu
        $start = Carbon::parse($this->tanggal_masuk . ' ' . $this->waktu_masuk); 
        $end   = Carbon::parse($this->tanggal_keluar . ' ' . $this->waktu_keluar); 
        // Hitung durasi
        $durasiMenit = $start->diffInMinutes($end);
        $jam = floor($durasiMenit / 60);
        $menit = $durasiMenit % 60;

        $totalDurasi = $jam . ' jam ' . $menit . ' menit';

        $this->durasiLembur = $totalDurasi;
        
        // echo "Durasi lembur: {$jam} jam {$menit} menit";
        $karyawan = Karyawan::find($id_karyawan);
        $this->name = $karyawan->nama_karyawan;
        $this->nip = $karyawan->nip;
        $this->jabatan = $karyawan->jabatan->nama_jabatan;
        $this->divisi = $karyawan->jabatan->divisi->nama_divisi;

    }

    public function updateStatus(){
        try {
            //code...
            $absensi = Lembur::find($this->idHari);
            $absensi->status = $this->statusLive;
            $absensi->alasan_ditolak = $this->alasan;
            $this->showModal = false;
            $absensi->save();
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    
    public function render()
    {
        $karyawan = Karyawan::all();
        
        $query = Lembur::query();
        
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
        $data = $query->paginate(5);
        return view('livewire.page.pengajuan-lembur.index', [
            'dataLembur' => $data,
            'dataKaryawan' => $karyawan
        ]);
    }
}
