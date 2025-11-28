<?php

namespace App\Livewire\Page\Presensi;

use App\Models\Karyawan;
use App\Models\Presensi;
use Livewire\Component;

class PagePresensi extends Component
{
    public $showFilter = false;
    // filter
    public $search;
    public $karyawan_id = [], $fromDate , $toDate, $status_filter, $rentang_waktu;
    public $filter_temp = [
        'rentang_waktu' => '',
    ];  

    public function filterSubmit(){
        
        $this->rentang_waktu = $this->filter_temp['rentang_waktu'];
        $this->showFilter = false;
    }
    public function render()
    {
        $karyawan = Karyawan::all();
        
        $query = Presensi::query();
        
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
        return view('livewire.page.presensi.page-presensi',[
            'dataPresensi'=> $data,
            'dataKaryawan' => $karyawan
        ]);
    }
}
