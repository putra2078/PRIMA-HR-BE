<?php

namespace App\Livewire\Page\RekapAbsensi;

use App\Models\Divisi;
use App\Models\HariLibur;
use App\Models\Karyawan;
use App\Models\KategoriAbsensi;
use App\Models\RekapAbsen as ModelsRekapAbsen;
use App\Services\ExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

use Exception;
use InvalidArgumentException;

class Index extends Component
{
    protected $exportService;

    // Konstanta untuk kategori absensi
    const ATTENDANCE_CATEGORIES = [
        'PRESENT' => ['1', '2', '9', '10'],
        'LEAVE' => ['3', '4', '5', '7'],
        'ABSENT' => ['8'],
        'HOLIDAY' => ['6'],
        'WEEKEND_ABSENT' => ['9']
    ];

    const ATTENDANCE_CODES = [
        '1' => ['code' => 'A', 'label' => 'Hadir', 'color' => 'C8E6C9'],
        '2' => ['code' => 'T', 'label' => 'Tugas Luar', 'color' => 'C8E6C9'],
        '3' => ['code' => 'S', 'label' => 'Sakit', 'color' => 'FFF9C4'],
        '4' => ['code' => 'I', 'label' => 'Izin', 'color' => 'FFCDD2'],
        '5' => ['code' => 'C', 'label' => 'Cuti', 'color' => 'B3E5FC'],
        '6' => ['code' => 'L', 'label' => 'Libur', 'color' => 'EF3232'],
        '7' => ['code' => 'E', 'label' => 'Gangguan Sistem', 'color' => 'B3E5FC'],
        '8' => ['code' => 'LL', 'label' => 'Lainnya', 'color' => 'F8BBD0'],
        '9' => ['code' => 'R', 'label' => 'Remote', 'color' => 'E0E0E0'],
        '10' => ['code' => 'W', 'label' => 'WFH', 'color' => 'FFFFFF'],
        '11' => ['code' => 'WN', 'label' => 'Weekend', 'color' => 'FFF9C4']
    ];

    public function render(Request $request)
    {
        try {
            // Extract and validate filter parameters
            $filters = $this->extractAndValidateFilters($request);

            // Get target date
            $targetDate = Carbon::createFromDate($filters['year'], $filters['month'], 1);

            // Get employees data with optimized query
            $employeesList = $this->getEmployeesWithAttendance(
                $filters['year'],
                $filters['month'],
                $filters['employee_id'],
                $filters['department']
            );

            // Generate all required data
            $viewData = $this->generateViewData($targetDate, $employeesList, $filters);

            return view('livewire.rekap-absen', $viewData);
        } catch (Exception $e) {
            Log::error('Error in attendance recap render: ' . $e->getMessage());
            return view('livewire.rekap-absen', [
                'error' => 'Terjadi kesalahan dalam memuat data absensi.'
            ]);
        }
    }

    /**
     * Extract, validate and sanitize filter parameters from request
     */
    public function extractAndValidateFilters(Request $request): array
    {
        $currentDate = Carbon::now();

        $filters = [
            'month' => (int) $request->get('month', $currentDate->month),
            'year' => (int) $request->get('year', $currentDate->year),
            'employee_id' => $request->get('employee_id', 'all'),
            'department' => $request->get('department', 'all'),
            'current_date' => $currentDate
        ];

        // Validate filters
        $this->validateFilters($filters);

        return $filters;
    }

    /**
     * Validate filter parameters
     */
    public function validateFilters(array $filters): void
    {
        if ($filters['month'] < 1 || $filters['month'] > 12) {
            throw new InvalidArgumentException('Bulan tidak valid');
        }

        if ($filters['year'] < 2000 || $filters['year'] > 2100) {
            throw new InvalidArgumentException('Tahun tidak valid');
        }

        if ($filters['employee_id'] !== 'all' && !is_numeric($filters['employee_id'])) {
            throw new InvalidArgumentException('ID karyawan tidak valid');
        }
    }

    /**
     * Generate all view data with optimized processing
     */
    public function generateViewData(Carbon $targetDate, $employeesList, array $filters): array
    {
        return [
            'targetDate' => $targetDate,
            'currentDate' => $filters['current_date'],
            'employeesList' => $employeesList,
            'departmentsList' => $this->getDepartments(),
            'calendarData' => $this->generateCalendarData($targetDate, $employeesList),
            'attendanceList' => $this->generateAttendanceList($employeesList),
            'attendanceSummary' => $this->calculateAttendanceSummary($employeesList),
            'employeeAttendanceSummary' => $this->calculateEmployeeSummary(
                $employeesList,
                $filters['year'],
                $filters['month']
            )
        ];
    }

    /**
     * Get employees with optimized query and scoping
     */
    public function getEmployeesWithAttendance($selectedYear, $selectedMonth, $selectedEmployeeId, $selectedDepartment)
    {
        try {
            $query = Karyawan::with([
                'jabatan.divisi',
                'rekapAbsens' => function ($query) use ($selectedYear, $selectedMonth) {
                    $query->whereYear('tanggal', $selectedYear)
                        ->whereMonth('tanggal', $selectedMonth)
                        ->orderBy('tanggal');
                }
            ]);

            if ($selectedEmployeeId !== 'all' && is_numeric($selectedEmployeeId)) {
                $query->where('id', $selectedEmployeeId);
            }

            if ($selectedDepartment !== 'all') {
                $query->whereHas('jabatan.divisi', function ($q) use ($selectedDepartment) {
                    $q->where('nama_divisi', $selectedDepartment);
                });
            }

            return $query->get();
        } catch (Exception $e) {
            Log::error('Error fetching employees with attendance: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get departments with caching
     */
    public function getDepartments()
    {
        return Divisi::pluck('nama_divisi')->toArray();
    }

    /**
     * Check if date is holiday with caching
     */
    public function isHoliday($date)
    {
        $holidays = $this->getHolidaysForMonth($date);
        return $holidays->contains('tanggal', $date);
    }

    /**
     * Get holiday info with caching
     */
    public function getHolidayInfo($date)
    {
        $holidays = $this->getHolidaysForMonth($date);
        return $holidays->where('tanggal', $date)->first();
    }

    /**
     * Get holidays for specific month with caching
     */
    public function getHolidaysForMonth($date)
    {
        $dateObj = Carbon::parse($date);
        $cacheKey = 'holidays_' . $dateObj->year . '_' . $dateObj->month;

        return Cache::remember($cacheKey, 3600, function () use ($dateObj) {
            return HariLibur::whereYear('tanggal', $dateObj->year)
                ->whereMonth('tanggal', $dateObj->month)
                ->get();
        });
    }

    /**
     * Generate calendar data with improved structure
     */
    public function generateCalendarData($targetDate, $employeesList)
    {
        try {
            $calendarData = [];
            $dates = $this->getCalendarDateRange($targetDate);

            foreach ($dates['weeks'] as $week) {
                $weekData = [];
                foreach ($week as $date) {
                    $weekData[] = $this->generateDayData($date, $targetDate, $employeesList);
                }
                $calendarData[] = $weekData;
            }

            return $calendarData;
        } catch (Exception $e) {
            Log::error('Error generating calendar data: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get calendar date range
     */
    public function getCalendarDateRange($targetDate): array
    {
        $startOfMonth = $targetDate->copy()->startOfMonth();
        $endOfMonth = $targetDate->copy()->endOfMonth();
        $startOfCalendar = $startOfMonth->copy()->startOfWeek(Carbon::MONDAY);
        $endOfCalendar = $endOfMonth->copy()->endOfWeek(Carbon::SUNDAY);

        $weeks = [];
        $currentDate = $startOfCalendar->copy();

        while ($currentDate->lte($endOfCalendar)) {
            $week = [];
            for ($dayIndex = 0; $dayIndex < 7; $dayIndex++) {
                $week[] = $currentDate->copy();
                $currentDate->addDay();
            }
            $weeks[] = $week;
        }

        return ['weeks' => $weeks];
    }

    /**
     * Generate data for a single day
     */
    public function generateDayData($date, $targetDate, $employeesList): array
    {
        $dateKey = $date->format('Y-m-d');
        $holidayInfo = $this->getHolidayInfo($dateKey);

        // Collect attendance records for this day
        $dayAttendanceRecords = $this->collectDayAttendanceRecords($dateKey, $employeesList);

        // Calculate summary
        $daySummary = $this->calculateDaySummary($dayAttendanceRecords);

        return [
            'date' => $dateKey,
            'day' => $date->day,
            'is_current_month' => $date->month == $targetDate->month,
            'is_weekend' => $date->isWeekend(),
            'is_today' => $date->isToday(),
            'is_holiday' => $holidayInfo !== null,
            'holiday_note' => $holidayInfo->keterangan ?? null,
            'attendances' => $this->formatAttendanceRecords($dayAttendanceRecords),
            'summary' => $daySummary
        ];
    }

    /**
     * Collect attendance records for a specific day
     */
    public function collectDayAttendanceRecords($dateKey, $employeesList)
    {
        $records = collect();

        foreach ($employeesList as $employee) {
            $attendance = $employee->rekapAbsens->where('tanggal', $dateKey)->first();
            if ($attendance) {
                $statusData = $this->getAttendanceStatusData($attendance->kategori_absensi_id);
                $records->push([
                    'employee_id' => $employee->id,
                    'employee_name' => $employee->nama_karyawan,
                    'kategori_absensi_id' => $attendance->kategori_absensi_id,
                    'status_data' => $statusData
                ]);
            }
        }

        return $records;
    }

    /**
     * Calculate summary for a single day
     */
    public function calculateDaySummary($dayAttendanceRecords): array
    {
        return [
            'hadir' => $dayAttendanceRecords->whereIn('kategori_absensi_id', self::ATTENDANCE_CATEGORIES['PRESENT'])->count(),
            'izin' => $dayAttendanceRecords->whereIn('kategori_absensi_id', self::ATTENDANCE_CATEGORIES['LEAVE'])->count(),
            'alpha' => $dayAttendanceRecords->whereIn('kategori_absensi_id', self::ATTENDANCE_CATEGORIES['ABSENT'])->count(),
            'libur' => $dayAttendanceRecords->whereIn('kategori_absensi_id', self::ATTENDANCE_CATEGORIES['HOLIDAY'])->count()
        ];
    }

    /**
     * Format attendance records for display
     */
    public function formatAttendanceRecords($dayAttendanceRecords): array
    {
        return $dayAttendanceRecords->map(function ($record) {
            return [
                'employee_id' => $record['employee_id'],
                'employee_name' => $record['employee_name'],
                'status' => $record['status_data']['label'],
                'class' => $record['status_data']['class'],
            ];
        })->toArray();
    }

    /**
     * Generate attendance list with improved performance
     */
    public function generateAttendanceList($employeesList)
    {
        try {
            $attendanceList = collect();

            foreach ($employeesList as $employee) {
                foreach ($employee->rekapAbsens as $attendance) {
                    $statusData = $this->getAttendanceStatusData($attendance->kategori_absensi_id);

                    $attendanceList->push([
                        'date' => Carbon::parse($attendance->tanggal)->format('d/m/Y'),
                        'employee_name' => $employee->nama_karyawan,
                        'department' => $employee->jabatan->divisi->nama_divisi ?? 'Unknown',
                        'status' => $statusData['label'],
                    ]);
                }
            }

            return $attendanceList->sortBy(['date', 'employee_name'])->values()->toArray();
        } catch (Exception $e) {
            Log::error('Error generating attendance list: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Calculate attendance summary using constants
     */
    public function calculateAttendanceSummary($employeesList)
    {
        try {
            return $employeesList->reduce(function ($summary, $employee) {
                $summary['total_employees']++;
                $summary['hadir'] += $employee->rekapAbsens->whereIn('kategori_absensi_id', self::ATTENDANCE_CATEGORIES['PRESENT'])->count();
                $summary['izin'] += $employee->rekapAbsens->whereIn('kategori_absensi_id', self::ATTENDANCE_CATEGORIES['LEAVE'])->count();
                $summary['alpha'] += $employee->rekapAbsens->whereIn('kategori_absensi_id', self::ATTENDANCE_CATEGORIES['ABSENT'])->count();
                $summary['libur'] += $employee->rekapAbsens->whereIn('kategori_absensi_id', self::ATTENDANCE_CATEGORIES['HOLIDAY'])->count();
                return $summary;
            }, [
                'total_employees' => 0,
                'hadir' => 0,
                'izin' => 0,
                'alpha' => 0,
                'libur' => 0,
            ]);
        } catch (Exception $e) {
            Log::error('Error calculating attendance summary: ' . $e->getMessage());
            return ['total_employees' => 0, 'hadir' => 0, 'izin' => 0, 'alpha' => 0, 'libur' => 0];
        }
    }

    /**
     * Calculate employee summary with improved logic
     */
    public function calculateEmployeeSummary($employeesList, $selectedYear, $selectedMonth)
{
    try {
        // Ambil jumlah hari kerja (exclude weekend & libur)
        $workingDaysCount = $this->getWorkingDaysInMonth($selectedYear, $selectedMonth);

        return $employeesList->map(function ($employee) use ($workingDaysCount) {
            $hadirCount = $employee->rekapAbsens->whereIn('kategori_absensi_id', self::ATTENDANCE_CATEGORIES['PRESENT'])->count();
            $izinCount  = $employee->rekapAbsens->whereIn('kategori_absensi_id', self::ATTENDANCE_CATEGORIES['LEAVE'])->count();
            $alphaCount = $employee->rekapAbsens->whereIn('kategori_absensi_id', self::ATTENDANCE_CATEGORIES['ABSENT'])->count();
            $liburCount = $employee->rekapAbsens->whereIn('kategori_absensi_id', self::ATTENDANCE_CATEGORIES['HOLIDAY'])->count();

            // Persentase berdasarkan hadir / hari kerja
            $attendancePercentage = $workingDaysCount > 0
                ? ($hadirCount / $workingDaysCount) * 100
                : 0;

            return [
                'name' => $employee->nama_karyawan,
                'department' => $employee->jabatan->divisi->nama_divisi ?? 'Belum ditentukan',
                'hadir' => $hadirCount,
                'izin' => $izinCount,
                'alpha' => $alphaCount,
                'libur' => $liburCount,
                'attendance_percentage' => round($attendancePercentage, 2),
            ];
        })->toArray();
    } catch (Exception $e) {
        Log::error('Error calculating employee summary: ' . $e->getMessage());
        return [];
    }
}

    /**
     * Get working days in month with proper date handling
     */
    public function getWorkingDaysInMonth($selectedYear, $selectedMonth)
{
    try {
        $startOfMonth = Carbon::createFromDate($selectedYear, $selectedMonth, 1);
        $endOfMonth   = $startOfMonth->copy()->endOfMonth();

        // Ambil semua tanggal libur bulan ini
        $holidays = HariLibur::whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->pluck('tanggal')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->toArray();

        $workingDaysCount = 0;
        $currentDate = $startOfMonth->copy();

        while ($currentDate->lte($endOfMonth)) {
            if (!$currentDate->isWeekend() && !in_array($currentDate->toDateString(), $holidays)) {
                $workingDaysCount++;
            }
            $currentDate->addDay();
        }

        return $workingDaysCount;
    } catch (Exception $e) {
        Log::error('Error calculating working days: ' . $e->getMessage());
        return 0;
    }
}


    /**
     * Get attendance status data using constants
     */
    public function getAttendanceStatusData($categoryId)
    {
        if (isset(self::ATTENDANCE_CODES[$categoryId])) {
            $code = self::ATTENDANCE_CODES[$categoryId];
            return [
                'type' => strtolower($code['label']),
                'label' => $code['label'],
                'class' => strtolower($code['code'])
            ];
        }

        // Try to get from database as fallback
        try {
            $kategori = KategoriAbsensi::find($categoryId);
            if ($kategori) {
                return [
                    'type' => strtolower($kategori->jenis),
                    'label' => $kategori->nama,
                    'class' => $kategori->kode ?? strtolower($kategori->nama)
                ];
            }
        } catch (Exception $e) {
            Log::warning('Error fetching category from database: ' . $e->getMessage());
        }

        return ['type' => 'alpha', 'label' => 'Alpha', 'class' => 'alpha'];
    }

    /**
     * AJAX method for day details with improved error handling
     */
    public function getDayDetails(Request $request)
    {
        try {
            $selectedDate = $request->get('date');

            if (!$selectedDate || !Carbon::canBeCreatedFromFormat($selectedDate, 'Y-m-d')) {
                return response()->json(['error' => 'Invalid date format'], 400);
            }

            $employeesWithAttendance = Karyawan::with([
                'jabatan.divisi',
                'rekapAbsens' => function ($query) use ($selectedDate) {
                    $query->where('tanggal', $selectedDate);
                }
            ])->whereHas('rekapAbsens', function ($query) use ($selectedDate) {
                $query->where('tanggal', $selectedDate);
            })->get();

            $dayDetails = $employeesWithAttendance->map(function ($employee) {
                $attendance = $employee->rekapAbsens->first();
                $statusData = $this->getAttendanceStatusData($attendance->kategori_absensi_id);

                return [
                    'employee_name' => $employee->nama_karyawan,
                    'department' => $employee->jabatan->divisi->nama_divisi ?? 'Unknown',
                    'status' => $statusData['label'],
                    'class' => $statusData['class'],
                ];
            })->values();

            return response()->json($dayDetails);
        } catch (Exception $e) {
            Log::error('Error getting day details: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to get day details'], 500);
        }
    }

    public function export(Request $request, ExportService $exportService)
    {
        return $exportService->exportToExcel($request);
    }
}
