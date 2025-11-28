<?php

namespace App\Livewire\Page\Dashboard;

use App\Models\Presensi;
use Livewire\Component;

class AttendanceTable extends Component
{
    public function render()
    {
        return view('livewire.page.dashboard.attendance-table', [
            'dataAttendance' => Presensi::paginate(5)
        ]);
    }
}
