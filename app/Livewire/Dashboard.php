<?php

namespace App\Livewire;

use App\Models\Absensi;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\Lembur;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $month = date('m');
        $totalDivisi = Jabatan::count();
        $totalPengajuanAbsensi = Absensi::whereMonth('created_at', $month)
            ->where('status', 'pending')
            ->count();

        $totalPengajuanLembur = Lembur::whereMonth('created_at', $month)
            ->where('status', 'pending')
            ->count();

        $totalKaryawan = Karyawan::count();

        return view('livewire.page.dashboard.dashboard', compact('totalDivisi', 'totalPengajuanAbsensi', 'totalPengajuanLembur', 'totalKaryawan'));
    }
}
