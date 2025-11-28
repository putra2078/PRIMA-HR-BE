<?php

namespace App\Livewire\Page\Dashboard;

use Carbon\Carbon;
use Livewire\Component;

class Kalender extends Component
{
    public $currentMonth;
    public $currentYear;
    public $daysInMonth;
    public $startOfMonth;
    public $today;

    public function mount()
    {
        $this->today = Carbon::today();
        $this->currentMonth = $this->today->month;
        $this->currentYear = $this->today->year;

        $this->generateCalendar();
    }

    public function previousMonth()
    {
        $date = Carbon::create($this->currentYear, $this->currentMonth, 1)->subMonth();
        $this->currentMonth = $date->month;
        $this->currentYear = $date->year;
        $this->generateCalendar();
    }

    public function nextMonth()
    {
        $date = Carbon::create($this->currentYear, $this->currentMonth, 1)->addMonth();
        $this->currentMonth = $date->month;
        $this->currentYear = $date->year;
        $this->generateCalendar();
    }

    public function generateCalendar()
    {
        $date = Carbon::create($this->currentYear, $this->currentMonth, 1);
        $this->daysInMonth = $date->daysInMonth;
        $this->startOfMonth = $date->dayOfWeek; // 0 = Minggu, 1 = Senin, dst
    }
    public function render()
    {
        return view('livewire.page.dashboard.kalender');
    }
}
