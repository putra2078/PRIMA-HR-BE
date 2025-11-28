<div>
    <div class="dark:bg-darkbg text-white font-sans ml-64">
        @section('title', 'Rekap Absen Bulanan')
        <div class="container mx-auto max-w-screen p-5">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6 rounded-xl mb-5 flex items-center gap-4">
                <i class="fas fa-calendar-alt text-2xl"></i>
                <div>
                    <h1 class="text-3xl font-semibold mb-1">Rekap Absensi Bulanan</h1>
                    <p class="text-blue-100">Multi Karyawan</p>
                </div>
            </div>


            <!-- Employee Filter & Controls -->
            <div class="dark:bg-darkbg p-4 rounded-lg mb-5">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                    <!-- Employee & Department Filters -->
                    <div class="flex flex-wrap items-center gap-4">
                        <!-- Employee Selection -->
                        <div class="flex flex-col">
                            <label for="employeeFilter" class="dark:text-white text-black text-sm font-medium mb-1">
                                Filter Karyawan:
                            </label>
                            <select id="employeeFilter"
                                class="dark:bg-gray-700 bg-gray-50 border border-gray-600 rounded-md px-3 py-2 dark:text-white text-black text-sm min-w-[200px]">
                                <option value="all">Semua Karyawan</option>
                                @foreach ($employeesList as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->nama_karyawan }} - {{ $employee->jabatan->divisi->nama_divisi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Department Filter -->
                        <div class="flex flex-col">
                            <label for="departmentFilter"
                                class="dark:text-gray-200 text-black text-sm font-medium mb-1">
                                Departemen:
                            </label>
                            <select id="departmentFilter"
                                class="dark:bg-gray-700 bg-gray-50 border border-gray-600 rounded-md px-3 py-2 dark:text-white text-black text-sm min-w-[150px]">
                                <option value="all">Semua Departemen</option>
                                @foreach ($departmentsList as $department)
                                    <option value="{{ $department }}"
                                        {{ request('department') == $department ? 'selected' : '' }}>
                                        {{ $department }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    <!-- View Toggle & Export Options -->
                    <div class="flex items-center gap-6">
                        <!-- Export Options Dropdown -->
                        <div class="flex flex-col gap-2">
                            <label class="dark:text-gray-200 text-black text-sm font-medium">
                                Export:
                            </label>
                            <div class="relative">
                                <button id="exportDropdownBtn"
                                    class="dark:bg-gray-700 bg-gray-50 dark:hover:bg-gray-600 dark:text-white text-black border border-gray-600 px-4 py-2 rounded-md transition-colors flex items-center gap-2 text-sm">
                                    <i class="fas fa-download"></i>
                                    <span>Export</span>
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </button>

                                <!-- Dropdown Menu -->
                                <div id="exportDropdown"
                                    class="absolute right-0 mt-2 w-48 dark:bg-gray-800 bg-gray-50 border dark:border-gray-700 dark:text-white text-black rounded-md shadow-lg z-50 hidden">
                                    <div class="py-1">
                                        <a href="{{ route('export.absensi') }}"
                                            class="w-full text-left px-4 py-2 text-sm dark:hover:bg-gray-700 hover:bg-gray-200 flex items-center gap-3"
                                            type="button">
                                            <i class="fas fa-file-excel text-green-400"></i>
                                            Export ke Excel
                                        </a>
                                        <button onclick="exportToPDF()"
                                            class="w-full text-left px-4 py-2 text-sm dark:hover:bg-gray-700 hover:bg-gray-200 flex items-center gap-3">
                                            <i class="fas fa-file-pdf text-red-400"></i>
                                            Export ke PDF
                                        </button>
                                        <button onclick="exportToCSV()"
                                            class="w-full text-left px-4 py-2 text-sm dark:hover:bg-gray-700 hover:bg-gray-200 flex items-center gap-3">
                                            <i class="fas fa-file-csv text-blue-400"></i>
                                            Export ke CSV
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- View Toggle -->
                        <div class="flex flex-col gap-2">
                            <label class="dark:text-gray-200 text-black text-sm font-medium">
                                Tampilan:
                            </label>
                            <div class="flex dark:bg-gray-700 bg-gray-50 rounded-md overflow-hidden">
                                <button id="listView"
                                    class="px-4 py-2 text-sm font-medium bg-blue-600 text-white transition-colors">
                                    <i class="fas fa-list mr-1"></i> List
                                </button>
                                <button id="gridView"
                                    class="px-4 py-2 text-sm font-medium text-gray-300 dark:hover:bg-gray-600 transition-colors">
                                    <i class="fas fa-th-large mr-1"></i> Grid
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Calendar Navigation -->
                <div class="flex justify-between items-center mb-5">
                    <button onclick="navigateMonth(-1)"
                        class="dark:bg-gray-700 bg-gray-50 hover:bg-gray-200 dark:hover:bg-gray-600 dark:text-white text-black border dark:border-gray-600 border-gray-800 px-4 py-2 rounded-md transition-colors flex items-center gap-2">
                        <i class="fas fa-chevron-left"></i>
                        <span class="hidden sm:inline">Bulan Sebelumnya</span>
                        <span class="sm:hidden">Prev</span>
                    </button>
                    <div class="text-xl dark:text-white text-black font-semibold cursor-pointer relative"
                        id="monthPickerToggle">
                        {{ $targetDate->locale('id')->isoFormat('MMMM YYYY') }}
                        <!-- Popup Calendar -->
                        <div id="monthPickerPopup"
                            class="absolute left-1/2 -translate-x-1/2 mt-2 z-50 dark:bg-dark-card bg-gray-100 border border-gray-700 rounded-xl shadow-2xl p-8 hidden min-w-[340px]">
                            <div class="flex flex-col gap-4">
                                <div class="flex justify-between items-center mb-4">
                                    <button id="prevYearBtn"
                                        class="px-4 py-2 rounded-lg text-lg dark:hover:bg-gray-700 hover:bg-gray-200">&lt;</button>
                                    <span id="pickerYear" class="font-bold text-2xl">{{ $targetDate->year }}</span>
                                    <button id="nextYearBtn"
                                        class="px-4 py-2 rounded-lg text-lg dark:hover:bg-gray-700 hover:bg-gray-200">&gt;</button>
                                </div>
                                <div class="grid grid-cols-3 gap-4 text-center">
                                    @foreach (['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $idx => $bulan)
                                        <button
                                            class="px-4 py-3 rounded-lg text-lg hover:bg-blue-700 hover:text-white transition-colors month-btn {{ $targetDate->month == $idx + 1 ? 'bg-blue-800 text-white' : 'dark:bg-gray-700 dark:text-gray-200' }} flex items-center justify-center"
                                            data-month="{{ $idx + 1 }}">
                                            {{ $bulan }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <button onclick="navigateMonth(1)"
                        class="dark:bg-gray-700 bg-gray-50 hover:bg-gray-200 dark:hover:bg-gray-600 dark:text-white text-black border dark:border-gray-600 border-gray-800 px-4 py-2 rounded-md transition-colors flex items-center gap-2">
                        <span class="hidden sm:inline">Bulan Selanjutnya</span>
                        <span class="sm:hidden">Next</span>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>

                <!-- Grid View (Default) -->
                <div id="gridViewContainer" class="calendar-view hidden">
                    <!-- Calendar -->
                    <div class="dark:bg-darkbg rounded-xl overflow-hidden mb-5">
                        <!-- Calendar Header -->
                        <div class="grid grid-cols-7 dark:bg-gray-700 bg-gray-300 border border-gray-700 rounded">
                            <div class="p-4 text-center font-semibold text-sm dark:text-gray-200 text-black">Sen</div>
                            <div class="p-4 text-center font-semibold text-sm dark:text-gray-200 text-black">Sel</div>
                            <div class="p-4 text-center font-semibold text-sm dark:text-gray-200 text-black">Rab</div>
                            <div class="p-4 text-center font-semibold text-sm dark:text-gray-200 text-black">Kam</div>
                            <div class="p-4 text-center font-semibold text-sm dark:text-gray-200 text-black">Jum</div>
                            <div class="p-4 text-center font-semibold text-sm dark:text-gray-200 text-black">Sab</div>
                            <div class="p-4 text-center font-semibold text-sm dark:text-gray-200 text-black">Min</div>
                        </div>

                        <!-- Calendar Body -->
                        <div
                            class="grid grid-cols-7 gap-px dark:bg-gray-800 bg-gray-50 border dark:border-gray-700 border-gray-800">
                            @foreach ($calendarData as $week)
                                @foreach ($week as $day)
                                    <div class="dark:bg-darkbg min-h-24 p-2 dark:hover:bg-gray-700 hover:bg-gray-100 transition-colors border dark:border-gray-700 border-black border-dark-border cursor-pointer
                                    {{ !$day['is_current_month'] ? 'opacity-30' : '' }}
                                    {{ $day['is_today'] ? 'bg-blue-600 hover:bg-blue-800 text-white' : '' }}"
                                        onclick="showDayDetails('{{ $day['date'] }}')">

                                        <div
                                            class="text-sm dark:text-white text-black font-medium mb-2 flex items-center justify-between">
                                            <span>{{ $day['day'] }}</span>
                                            @if ($day['is_weekend'])
                                                <span class="text-xs text-blue-400 font-semibold ml-1">Weekend</span>
                                            @endif
                                        </div>


                                        <div class="text-sm font-medium mb-2 flex items-center justify-between">
                                            {{-- <span>{{ $day['date'] }}</span> --}}
                                            @if ($day['is_holiday'])
                                                <span
                                                    class="text-xs text-red-500 font-semibold ml-1">{{ $day['holiday_note'] }}</span>
                                            @endif
                                        </div>

                                        <!-- Multi-employee attendance indicators -->
                                        @if (isset($day['attendances']) && count($day['attendances']) > 0)
                                            <div class="flex flex-wrap gap-1">
                                                @foreach ($day['attendances'] as $attendance)
                                                    <div class="w-2 h-2 rounded-full status-{{ $attendance['class'] }}"
                                                        title="{{ $attendance['employee_name'] }} - {{ $attendance['status'] }}">
                                                    </div>
                                                @endforeach
                                            </div>

                                            <!-- Summary for the day -->
                                            <div class="text-xs dark:text-gray-400 text-black mt-1">
                                                <div class="flex justify-between">
                                                    <span class="text-green-400 font-bold">H:
                                                        {{ $day['summary']['hadir'] ?? 0 }}</span>
                                                    <span class="text-amber-400 font-bold">I:
                                                        {{ $day['summary']['izin'] ?? 0 }}</span>
                                                    <span class="text-red-400 font-bold">A:
                                                        {{ $day['summary']['alpha'] ?? 0 }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Attendance Table Component --}}
                @php
                    // Configuration Constants
                    $config = [
                        'attendance_mapping' => [
                            '1' => [
                                'code' => 'H',
                                'label' => 'Hadir',
                                'class' => 'bg-green-500',
                                'category' => 'hadir',
                            ],
                            '2' => [
                                'code' => 'T',
                                'label' => 'Tugas Luar/Remote/WFH',
                                'class' => 'bg-green-500',
                                'category' => 'hadir',
                            ],
                            '3' => [
                                'code' => 'S',
                                'label' => 'Sakit',
                                'class' => 'bg-yellow-500',
                                'category' => 'sakit',
                            ],
                            '4' => ['code' => 'I', 'label' => 'Izin', 'class' => 'bg-red-400', 'category' => 'izin'],
                            '5' => ['code' => 'C', 'label' => 'Cuti', 'class' => 'bg-blue-400', 'category' => 'cuti'],
                            '6' => ['code' => 'L', 'label' => 'Libur', 'class' => 'bg-red-700', 'category' => 'libur'],
                            '7' => [
                                'code' => 'E',
                                'label' => 'Gangguan Sistem',
                                'class' => 'bg-blue-400',
                                'category' => 'izin',
                            ],
                            '8' => [
                                'code' => 'LL',
                                'label' => 'Lainnya',
                                'class' => 'bg-pink-400',
                                'category' => 'alpha',
                            ],
                            '9' => [
                                'code' => 'R',
                                'label' => 'Remote',
                                'class' => 'bg-green-800',
                                'category' => 'remote',
                            ],
                            '10' => [
                                'code' => 'W',
                                'label' => 'WFH',
                                'class' => 'bg-purple-600',
                                'category' => 'hadir',
                            ],
                            '11' => [
                                'code' => 'WN',
                                'label' => 'Weekend',
                                'class' => 'bg-blue-500',
                                'category' => 'weekend',
                            ],
                        ],
                        'legend_items' => [
                            ['color' => 'bg-green-500', 'label' => 'Hadir (H)'],
                            ['color' => 'bg-yellow-500', 'label' => 'Sakit (S)'],
                            ['color' => 'bg-red-500', 'label' => 'Izin (I)'],
                            ['color' => 'bg-blue-500', 'label' => 'Cuti (C)'],
                            ['color' => 'bg-red-600', 'label' => 'Libur (L)'],
                            ['color' => 'bg-blue-600', 'label' => 'Weekend (WN)'],
                            ['color' => 'bg-green-600', 'label' => 'Remote (R)'],
                            ['color' => 'bg-purple-600', 'label' => 'WFH (W)'],
                        ],
                        'summary_columns' => [
                            ['key' => 'hadir', 'label' => 'H', 'title' => 'Hadir'],
                            ['key' => 'tugas_luar', 'label' => 'T', 'title' => 'Tugas Luar/Remote/WFH'],
                            ['key' => 'sakit', 'label' => 'S', 'title' => 'Sakit'],
                            ['key' => 'izin', 'label' => 'I', 'title' => 'Izin'],
                            ['key' => 'cuti', 'label' => 'C', 'title' => 'Cuti'],
                            ['key' => 'alpha', 'label' => 'A', 'title' => 'Alpha'],
                        ],
                    ];

                    // Process calendar dates
                    $processedDates = collect($calendarData)
                        ->flatten(1)
                        ->filter(fn($day) => $day['is_current_month'])
                        ->values();

                    // Process attendance matrix
                    $attendanceProcessor = function ($employeesList, $processedDates, $attendanceMapping) {
                        $matrix = [];

                        foreach ($employeesList as $employee) {
                            $employeeData = [
                                'id' => $employee->id,
                                'name' => $employee->nama_karyawan,
                                'department' => $employee->jabatan->divisi->nama_divisi ?? 'Tidak Diketahui',
                                'dates' => [],
                                'summary' => array_fill_keys(
                                    ['hadir', 'tugas_luar', 'sakit', 'izin', 'cuti', 'alpha', 'libur'],
                                    0,
                                ),
                            ];

                            foreach ($processedDates as $day) {
                                $attendance = $employee->rekapAbsens->where('tanggal', $day['date'])->first();
                                $dateData = [
                                    'status' => '',
                                    'class' => '',
                                    'is_weekend' => $day['is_weekend'],
                                    'is_holiday' => $day['is_holiday'],
                                ];

                                if ($attendance && isset($attendanceMapping[$attendance->kategori_absensi_id])) {
                                    $mapping = $attendanceMapping[$attendance->kategori_absensi_id];
                                    $dateData['status'] = $mapping['code'];
                                    $dateData['class'] = $mapping['class'];

                                    // Count summary
                                    $category = $mapping['category'];
                                    if (array_key_exists($category, $employeeData['summary'])) {
                                        $employeeData['summary'][$category]++;
                                    }
                                } elseif (!$day['is_weekend'] && !$day['is_holiday'] && !$attendance) {
                                    // Mark as alpha for missing attendance on working days
                                    $employeeData['summary']['alpha']++;
                                }

                                $employeeData['dates'][] = $dateData;
                            }

                            // Calculate attendance percentage
                            $totalWorkDays = array_sum(
                                array_intersect_key(
                                    $employeeData['summary'],
                                    array_flip(['hadir', 'sakit', 'izin', 'cuti', 'alpha']),
                                ),
                            );
                            $employeeData['percentage'] =
                                $totalWorkDays > 0
                                    ? round(($employeeData['summary']['hadir'] / $totalWorkDays) * 100, 1)
                                    : 0;

                            $matrix[] = $employeeData;
                        }

                        return collect($matrix);
                    };

                    $attendanceMatrix = $attendanceProcessor(
                        $employeesList,
                        $processedDates,
                        $config['attendance_mapping'],
                    );

                    // Calculate grand totals
                    $grandTotal = $attendanceMatrix->reduce(function ($carry, $employee) {
                        foreach ($employee['summary'] as $key => $value) {
                            $carry[$key] = ($carry[$key] ?? 0) + $value;
                        }
                        return $carry;
                    }, []);

                    $totalWorkDays = array_sum(
                        array_intersect_key($grandTotal, array_flip(['hadir', 'sakit', 'izin', 'cuti', 'alpha'])),
                    );
                    $overallPercentage =
                        $totalWorkDays > 0 ? round(($grandTotal['hadir'] / $totalWorkDays) * 100, 1) : 0;
                @endphp

                {{-- Main Container --}}
                <div id="listViewContainer" class="attendance-table-view min-h-full">

                    {{-- Custom CSS untuk fixed table layout --}}
                    <style>
                        .attendance-table {
                            table-layout: fixed;
                            width: 100%;
                        }

                        /* Fixed column widths */
                        .col-no {
                            width: 60px;
                            min-width: 60px;
                            max-width: 60px;
                        }

                        .col-name {
                            width: 220px;
                            min-width: 220px;
                            max-width: 220px;
                        }

                        .col-dept {
                            width: 140px;
                            min-width: 140px;
                            max-width: 140px;
                        }

                        .col-date {
                            width: 50px;
                            min-width: 50px;
                            max-width: 50px;
                        }

                        .col-summary {
                            width: 60px;
                            min-width: 60px;
                            max-width: 60px;
                        }

                        /* Ensure consistent cell sizing */
                        .attendance-table td,
                        .attendance-table th {
                            min-height: 40px;
                            box-sizing: border-box;
                            overflow: hidden;
                        }

                        /* Status badge consistent sizing */
                        .status-badge {
                            width: 28px;
                            height: 28px;
                            min-width: 28px;
                            min-height: 28px;
                            flex-shrink: 0;
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                        }

                        /* Prevent text overflow */
                        .truncate-text {
                            white-space: nowrap;
                            overflow: hidden;
                            text-overflow: ellipsis;
                            max-width: 100%;
                        }
                    </style>

                    {{-- Legend Component --}}
                    <div class="mb-6">
                        <h3 class="text-sm font-semibold dark:text-white text-black mb-3">Keterangan Status:</h3>
                        <div class="flex flex-wrap gap-4 text-sm">
                            @foreach ($config['legend_items'] as $item)
                                <div class="flex items-center gap-2">
                                    <div class="w-4 h-4 {{ $item['color'] }} rounded shadow-sm"></div>
                                    <span class="dark:text-white text-black">{{ $item['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Table Container --}}
                    <div class="dark:bg-gray-800 bg-gray-200 rounded-xl shadow-2xl border border-gray-700 my-12">
                        <div class="overflow-x-auto max-h-[70vh] p-2">

                            {{-- Main Table with Fixed Layout --}}
                            <table class="attendance-table text-sm border-collapse dark:bg-gray-800 bg-gray-100">

                                {{-- Table Header --}}
                                <thead class="sticky top-0 z-20 dark:bg-gray-700 bg-gray-100 shadow-sm">
                                    <tr>
                                        {{-- Fixed Columns --}}
                                        <th
                                            class="col-no dark:bg-gray-700 bg-gray-100 dark:text-white text-black border border-gray-600 p-3 text-center font-semibold sticky left-0 z-30">
                                            No
                                        </th>
                                        <th
                                            class="col-name dark:bg-gray-700 bg-gray-100 dark:text-white text-black border border-gray-600 p-3 text-left font-semibold sticky left-[60px] z-30">
                                            Nama Karyawan
                                        </th>
                                        <th
                                            class="col-dept dark:bg-gray-700 bg-gray-100 dark:text-white text-black border border-gray-600 p-3 text-center font-semibold sticky left-[280px] z-30">
                                            Divisi
                                        </th>

                                        {{-- Date Headers --}}
                                        @foreach ($processedDates as $day)
                                            <th class="col-date border border-gray-600 p-2 text-center font-semibold
                                {{ $day['is_weekend'] ? 'bg-blue-600 text-blue-200' : 'dark:bg-gray-700 bg-gray-100 dark:text-white text-black' }}
                                {{ $day['is_holiday'] ? 'bg-red-600 text-red-200' : '' }}"
                                                title="{{ $day['is_holiday'] ? $day['holiday_note'] ?? 'Hari Libur' : '' }}">
                                                <div class="text-xs font-bold">{{ $day['day'] }}</div>
                                                @if ($day['is_weekend'])
                                                    <div class="text-[10px] text-blue-300 font-medium">WN</div>
                                                @endif
                                                @if ($day['is_holiday'])
                                                    <div class="text-[10px] text-red-300 font-medium">L</div>
                                                @endif
                                            </th>
                                        @endforeach

                                        {{-- Summary Headers --}}
                                        @foreach ($config['summary_columns'] as $col)
                                            <th class="col-summary dark:bg-gray-700 bg-gray-100 dark:text-white text-black border border-gray-600 p-3 text-center font-semibold"
                                                title="{{ $col['title'] }}">
                                                {{ $col['label'] }}
                                            </th>
                                        @endforeach
                                        <th class="col-summary dark:bg-gray-700 bg-gray-100 dark:text-white text-black border border-gray-600 p-3 text-center font-semibold"
                                            title="Persentase Kehadiran">
                                            %
                                        </th>
                                    </tr>
                                </thead>

                                {{-- Table Body --}}
                                <tbody>
                                    @foreach ($attendanceMatrix as $index => $employee)
                                        <tr
                                            class="border dark:border-gray-600 transition-colors duration-150 hover:bg-gray-50 dark:hover:bg-gray-700">
                                            {{-- Fixed Columns --}}
                                            <td
                                                class="col-no dark:bg-gray-800 bg-gray-100 dark:text-white text-black border border-gray-600 p-3 text-center font-medium sticky left-0 z-10">
                                                {{ $index + 1 }}
                                            </td>
                                            <td
                                                class="col-name dark:bg-gray-800 bg-gray-100 dark:text-white text-black border border-gray-600 p-3 text-left font-medium sticky left-[60px] z-10">
                                                <div class="truncate-text" title="{{ $employee['name'] }}">
                                                    {{ $employee['name'] }}
                                                </div>
                                            </td>
                                            <td
                                                class="col-dept dark:bg-gray-800 bg-gray-100 dark:text-white text-black border border-gray-600 p-3 text-center text-xs sticky left-[280px] z-10">
                                                <div class="truncate-text" title="{{ $employee['department'] }}">
                                                    {{ $employee['department'] }}
                                                </div>
                                            </td>

                                            {{-- Attendance Status Cells --}}
                                            @foreach ($employee['dates'] as $dateAttendance)
                                                <td
                                                    class="col-date border border-gray-600 p-2 text-center relative
                                    {{ $dateAttendance['is_weekend'] ? 'dark:bg-blue-600' : 'dark:bg-gray-800 bg-gray-100' }}
                                    {{ $dateAttendance['is_holiday'] ? 'dark:bg-red-600' : '' }}">
                                                    @if ($dateAttendance['status'])
                                                        <span
                                                            class="status-badge text-xs font-bold rounded-md text-white shadow-sm
                                            {{ $dateAttendance['is_holiday'] ? 'bg-red-600' : $dateAttendance['class'] }}">
                                                            {{ $dateAttendance['is_holiday'] ? 'L' : $dateAttendance['status'] }}
                                                        </span>
                                                    @elseif ($dateAttendance['is_holiday'])
                                                        <span
                                                            class="status-badge text-xs font-bold rounded-md text-white shadow-sm bg-red-600">
                                                            L
                                                        </span>
                                                    @endif
                                                </td>
                                            @endforeach

                                            {{-- Summary Columns --}}
                                            @foreach ($config['summary_columns'] as $col)
                                                <td
                                                    class="col-summary dark:bg-gray-700 bg-gray-100 dark:text-white text-black border border-gray-600 p-3 text-center font-bold">
                                                    {{ $employee['summary'][$col['key']] }}
                                                </td>
                                            @endforeach
                                            <td
                                                class="col-summary dark:bg-gray-700 bg-gray-100 dark:text-white text-black border border-gray-600 p-3 text-center font-bold">
                                                {{ $employee['percentage'] }}%
                                            </td>
                                        </tr>
                                    @endforeach

                                    {{-- Total Summary Row --}}
                                    @if ($attendanceMatrix->isNotEmpty())
                                        <tr class="dark:bg-gray-800 bg-gray-100 font-bold border-t-2 border-gray-500">
                                            <td
                                                class="col-no border border-gray-600 p-3 text-center sticky left-0 z-10 dark:bg-gray-800 bg-gray-100 dark:text-white text-black">
                                                <i class="fas fa-calculator text-sm"></i>
                                            </td>
                                            <td
                                                class="col-name border border-gray-600 p-3 text-left sticky left-[60px] z-10 dark:bg-gray-800 bg-gray-100 dark:text-white text-black">
                                                <strong>TOTAL KESELURUHAN</strong>
                                            </td>
                                            <td
                                                class="col-dept border border-gray-600 p-3 text-center sticky left-[280px] z-10 dark:bg-gray-800 bg-gray-100 dark:text-white text-black">
                                                {{ $attendanceMatrix->count() }} Karyawan
                                            </td>

                                            {{-- Daily Totals --}}
                                            @foreach ($processedDates as $day)
                                                @php
                                                    $dailyCount = 0;
                                                    if (isset($day['summary'])) {
                                                        $dailyCount =
                                                            ($day['summary']['hadir'] ?? 0) +
                                                            ($day['summary']['tugas_luar'] ?? 0);
                                                    }
                                                @endphp
                                                <td
                                                    class="col-date border border-gray-600 p-2 text-center text-sm font-bold
                                    {{ $day['is_weekend'] ? 'dark:bg-blue-950' : 'dark:bg-gray-800 bg-gray-100' }}
                                    {{ $day['is_holiday'] ? 'dark:bg-red-900' : '' }} dark:text-white text-black">
                                                    {{ $dailyCount > 0 ? $dailyCount : '—' }}
                                                </td>
                                            @endforeach

                                            {{-- Grand Totals --}}
                                            @foreach ($config['summary_columns'] as $col)
                                                <td
                                                    class="col-summary dark:bg-gray-700 bg-gray-100 dark:text-white text-black border border-gray-600 p-3 text-center font-bold">
                                                    {{ $grandTotal[$col['key']] ?? 0 }}
                                                </td>
                                            @endforeach
                                            <td
                                                class="col-summary dark:bg-gray-700 bg-gray-100 dark:text-white text-black border border-gray-600 p-3 text-center font-bold">
                                                {{ $overallPercentage }}%
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Additional Styles --}}
                @push('styles')
                    <style>
                        .bg-gray-650 {
                            background-color: #4a5568;
                        }

                        .bg-gray-750 {
                            background-color: #2d374a;
                        }

                        .bg-blue-950 {
                            background-color: #1e3a8a;
                        }

                        .bg-red-950 {
                            background-color: #7f1d1d;
                        }

                        .bg-red-900 {
                            background-color: #991b1b;
                        }

                        /* Holiday cells styling */
                        .holiday-cell {
                            background-color: #991b1b !important;
                            border-color: #dc2626;
                        }

                        .holiday-cell .holiday-badge {
                            background-color: #dc2626 !important;
                            color: white;
                            animation: pulse 2s infinite;
                        }

                        @keyframes pulse {

                            0%,
                            100% {
                                opacity: 1;
                            }

                            50% {
                                opacity: 0.8;
                            }
                        }

                        /* Smooth scrollbar */
                        .overflow-auto::-webkit-scrollbar {
                            width: 8px;
                            height: 8px;
                        }

                        .overflow-auto::-webkit-scrollbar-track {
                            background: #374151;
                            border-radius: 4px;
                        }

                        .overflow-auto::-webkit-scrollbar-thumb {
                            background: #6b7280;
                            border-radius: 4px;
                        }

                        .overflow-auto::-webkit-scrollbar-thumb:hover {
                            background: #9ca3af;
                        }
                    </style>
                @endpush

                <!-- Summary Cards -->
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                    <!-- Total Karyawan -->
                    <div
                        class="bg-purple-600 border border-purple-600 rounded-xl p-5 text-center relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-purple-500"></div>
                        <div class="text-sm mb-2 text-white">Total Karyawan</div>
                        <div class="text-3xl font-bold mb-1 dark:text-white">
                            {{ $attendanceSummary['total_employees'] }}</div>
                        <div class="text-xs text-white">orang</div>
                    </div>

                    <!-- Hadir Card -->
                    <div
                        class="bg-green-600 border border-green-600 rounded-xl p-5 text-center relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-green-500"></div>
                        <div class="text-sm mb-2 text-white">Total Hadir</div>
                        <div class="text-3xl font-bold mb-1">{{ $attendanceSummary['hadir'] }}</div>
                        <div class="text-xs text-white">hari</div>
                    </div>

                    <!-- Izin Card -->
                    <div
                        class="bg-amber-500 border border-amber-600 rounded-xl p-5 text-center relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
                        <div class="text-sm mb-2 text-white">Total Izin</div>
                        <div class="text-3xl font-bold mb-1">{{ $attendanceSummary['izin'] }}</div>
                        <div class="text-xs text-white">hari</div>
                    </div>

                    <!-- Alpha Card -->
                    <div class="bg-red-600 border border-red-600 rounded-xl p-5 text-center relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-red-500"></div>
                        <div class="text-sm mb-2 text-white">Total Alpha</div>
                        <div class="text-3xl font-bold mb-1">{{ $attendanceSummary['alpha'] }}</div>
                        <div class="text-xs text-white">hari</div>
                    </div>

                    <!-- Libur Card -->
                    <div
                        class="bg-blue-600 border border-blue-600 rounded-xl p-5 text-center relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-blue-500"></div>
                        <div class="text-sm mb-2 text-white">Hari Libur</div>
                        <div class="text-3xl font-bold mb-1">{{ $attendanceSummary['libur'] }}</div>
                        <div class="text-xs text-white">hari</div>
                    </div>
                </div>

                <!-- Employee Summary Table -->
                <div class="dark:bg-darkbg rounded-xl overflow-hidden mb-5">
                    <div class="p-4 dark:bg-gray-700 bg-gray-400">
                        <h3 class="text-lg font-semibold dark:text-gray-200 text-white">Ringkasan Per Karyawan</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="dark:bg-gray-800 bg-gray-200">
                                <tr>
                                    <th class="p-4 text-left text-sm font-semibold dark:text-gray-200 text-black">Nama
                                        Karyawan</th>
                                    <th class="p-4 text-left text-sm font-semibold dark:text-gray-200 text-black">
                                        Departemen</th>
                                    <th class="p-4 text-center text-sm font-semibold dark:text-white text-black">Hadir
                                    </th>
                                    <th class="p-4 text-center text-sm font-semibold dark:text-white text-black">Izin
                                    </th>
                                    <th class="p-4 text-center text-sm font-semibold dark:text-white text-black">Alpha
                                    </th>
                                    <th class="p-4 text-center text-sm font-semibold dark:text-white text-black">Libur
                                    </th>
                                    <th class="p-4 text-center text-sm font-semibold dark:text-white text-black">
                                        Persentase
                                        Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($employeeAttendanceSummary as $empSummary)
                                    <tr
                                        class="border-b border-gray-700 dark:hover:bg-gray-800 hover:bg-gray-100 transition-colors">
                                        <td class="p-4 dark:text-white text-black text-sm font-medium">
                                            {{ $empSummary['name'] }}</td>
                                        <td class="p-4 dark:text-white text-black text-sm">
                                            {{ $empSummary['department'] }}</td>
                                        <td class="p-4 text-center text-sm dark:text-white text-black font-semibold">
                                            {{ $empSummary['hadir'] }}</td>
                                        <td class="p-4 text-center text-sm dark:text-white text-black font-semibold">
                                            {{ $empSummary['izin'] }}</td>
                                        <td class="p-4 text-center text-sm dark:text-white text-black font-semibold">
                                            {{ $empSummary['alpha'] }}</td>
                                        <td class="p-4 text-center text-sm dark:text-white text-black font-semibold">
                                            {{ $empSummary['libur'] }}</td>
                                        <td class="p-4 text-center text-sm">
                                            <div class="flex items-center justify-center gap-2">
                                                <div class="w-16 h-2 bg-gray-700 rounded-full overflow-hidden">
                                                    <div class="h-full bg-green-500 transition-all duration-300"
                                                        style="width: {{ $empSummary['attendance_percentage'] }}%">
                                                    </div>
                                                </div>
                                                <span
                                                    class="text-xs dark:text-white text-black font-medium">{{ number_format($empSummary['attendance_percentage'], 1) }}%</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Legend -->
                <div class="mt-8 dark:bg-darkbg p-4 rounded-lg">
                    <h3 class="text-lg font-semibold dark:text-white text-black mb-3">Keterangan Status:</h3>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 rounded-full status-hadir"></div>
                            <span class="text-sm dark:text-white text-black">Hadir</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 rounded-full status-izin"></div>
                            <span class="text-sm dark:text-white text-black">Izin</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 rounded-full status-alpha"></div>
                            <span class="text-sm dark:text-white text-black">Alpha</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 rounded-full status-libur"></div>
                            <span class="text-sm dark:text-white text-black">Libur</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-4 h-4 rounded-full status-weekend"></div>
                            <span class="text-sm dark:text-white text-black">Weekend</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal -->
            <div id="dayDetailsModal"
                class="fixed inset-0  bg-opacity-50 z-50 hidden flex items-center justify-center">
                <div class="bg-white w-full max-w-3xl rounded-lg shadow-lg p-6 relative">
                    <!-- Tombol close -->
                    <button onclick="closeModal()"
                        class="absolute top-2 right-3 text-2xl text-gray-600 hover:text-red-500">&times;</button>

                    <!-- Judul Modal -->
                    <h2 id="modalTitle" class="text-xl font-semibold mb-4 text-gray-800">Detail Absensi</h2>

                    <!-- Konten akan diisi via JS -->
                    <div id="modalContent">
                        <div class="text-center py-4">
                            <i class="fas fa-spinner fa-spin text-xl text-gray-500"></i>
                        </div>
                    </div>
                </div>
            </div>


            <script>
                // Month Picker Popup Logic
                document.addEventListener('DOMContentLoaded', function() {
                    const toggle = document.getElementById('monthPickerToggle');
                    const popup = document.getElementById('monthPickerPopup');
                    const pickerYear = document.getElementById('pickerYear');
                    const prevYearBtn = document.getElementById('prevYearBtn');
                    const nextYearBtn = document.getElementById('nextYearBtn');
                    let currentYear = parseInt(pickerYear.textContent);

                    toggle.addEventListener('click', function(e) {
                        popup.classList.toggle('hidden');
                        e.stopPropagation();
                    });

                    document.addEventListener('click', function(e) {
                        if (!popup.contains(e.target) && !toggle.contains(e.target)) {
                            popup.classList.add('hidden');
                        }
                    });

                    prevYearBtn.addEventListener('click', function(e) {
                        currentYear--;
                        pickerYear.textContent = currentYear;
                        e.stopPropagation();
                    });

                    nextYearBtn.addEventListener('click', function(e) {
                        currentYear++;
                        pickerYear.textContent = currentYear;
                        e.stopPropagation();
                    });

                    popup.querySelectorAll('.month-btn').forEach(function(btn) {
                        btn.addEventListener('click', function(e) {
                            const month = this.getAttribute('data-month');
                            const url = new URL(window.location);
                            url.searchParams.set('month', month);
                            url.searchParams.set('year', currentYear);
                            window.location.href = url.toString();
                            e.stopPropagation();
                        });
                    });

                    // View Toggle
                    const gridViewBtn = document.getElementById('gridView');
                    const listViewBtn = document.getElementById('listView');
                    const gridContainer = document.getElementById('gridViewContainer');
                    const listContainer = document.getElementById('listViewContainer');

                    gridViewBtn.addEventListener('click', function() {
                        gridContainer.classList.remove('hidden');
                        listContainer.classList.add('hidden');
                        gridViewBtn.classList.add('bg-blue-600', 'text-white');
                        gridViewBtn.classList.remove('text-gray-300');
                        listViewBtn.classList.remove('bg-blue-600', 'text-white');
                        listViewBtn.classList.add('text-gray-300');
                    });

                    listViewBtn.addEventListener('click', function() {
                        listContainer.classList.remove('hidden');
                        gridContainer.classList.add('hidden');
                        listViewBtn.classList.add('bg-blue-600', 'text-white');
                        listViewBtn.classList.remove('text-gray-300');
                        gridViewBtn.classList.remove('bg-blue-600', 'text-white');
                        gridViewBtn.classList.add('text-gray-300');
                    });

                    // Filter functionality
                    const employeeFilter = document.getElementById('employeeFilter');
                    const departmentFilter = document.getElementById('departmentFilter');

                    employeeFilter.addEventListener('change', function() {
                        updateFilters();
                    });

                    departmentFilter.addEventListener('change', function() {
                        updateFilters();
                    });
                });

                function navigateMonth(direction) {
                    const currentUrl = new URL(window.location);
                    const currentMonth = parseInt(currentUrl.searchParams.get('month') || {{ $currentDate->month }});
                    const currentYear = parseInt(currentUrl.searchParams.get('year') || {{ $currentDate->year }});

                    let newMonth = currentMonth + direction;
                    let newYear = currentYear;

                    if (newMonth > 12) {
                        newMonth = 1;
                        newYear++;
                    } else if (newMonth < 1) {
                        newMonth = 12;
                        newYear--;
                    }

                    currentUrl.searchParams.set('month', newMonth);
                    currentUrl.searchParams.set('year', newYear);

                    window.location.href = currentUrl.toString();
                }

                function updateFilters() {
                    const currentUrl = new URL(window.location);
                    const employeeId = document.getElementById('employeeFilter').value;
                    const department = document.getElementById('departmentFilter').value;

                    if (employeeId !== 'all') {
                        currentUrl.searchParams.set('employee_id', employeeId);
                    } else {
                        currentUrl.searchParams.delete('employee_id');
                    }

                    if (department !== 'all') {
                        currentUrl.searchParams.set('department', department);
                    } else {
                        currentUrl.searchParams.delete('department');
                    }

                    window.location.href = currentUrl.toString();
                }

                function showDayDetails(date) {
                    const modal = document.getElementById('dayDetailsModal');
                    const title = document.getElementById('modalTitle');
                    const content = document.getElementById('modalContent');

                    title.textContent = `Detail Absensi - ${date}`;
                    content.innerHTML = `
            <div class="text-center py-4">
                <svg class="animate-spin h-6 w-6 text-gray-500 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <p class="mt-2 text-gray-500">Memuat data...</p>
            </div>`;

                    modal.classList.remove('hidden');

                    fetch(`/day-details?date=${date}`)
                        .then(response => response.json())
                        .then(data => {
                            let html = `
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border border-gray-200">
                            <thead class="bg-gray-700 text-gray-100">
                                <tr>
                                    <th class="p-3">No.</th>
                                    <th class="p-3">Karyawan</th>
                                    <th class="p-3">Departemen</th>
                                    <th class="p-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-800">`;

                            if (data.length === 0) {
                                html += `
                        <tr>
                            <td colspan="4" class="p-4 text-center text-gray-400">Tidak ada data absensi.</td>
                        </tr>`;
                            } else {
                                data.forEach((attendance, index) => {
                                    html += `
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="p-3">${index + 1}</td>
                                <td class="p-3 font-medium text-gray-800">${attendance.employee_name}</td>
                                <td class="p-3 font-medium text-gray-800">${attendance.department}</td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded font-medium text-gray-800 ${attendance.class}">${attendance.status}</span>
                                </td>
                            </tr>`;
                                });
                            }

                            html += `</tbody></table></div>`;
                            content.innerHTML = html;
                        })
                        .catch(error => {
                            console.error(error);
                            content.innerHTML = '<div class="text-red-500 text-center py-4">Gagal memuat data.</div>';
                        });
                }

                function closeModal() {
                    document.getElementById('dayDetailsModal').classList.add('hidden');
                }
            </script>

            {{-- Export to excel --}}
            <script>
                // Export Functions
                function exportToExcel() {
                    showLoadingOverlay();

                    const params = new URLSearchParams();
                    params.append('month', getUrlParam('month') || {{ $currentDate->month }});
                    params.append('year', getUrlParam('year') || {{ $currentDate->year }});

                    const employeeId = document.getElementById('employeeFilter').value;
                    const department = document.getElementById('departmentFilter').value;

                    if (employeeId !== 'all') {
                        params.append('employee_id', employeeId);
                    }

                    if (department !== 'all') {
                        params.append('department', department);
                    }

                    // Create a temporary link to download
                    const link = document.createElement('a');
                    link.href = `/rekap-absen/export?${params.toString()}`;
                    link.download = '';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    // Hide loading after a delay
                    setTimeout(() => {
                        hideLoadingOverlay();
                    }, 2000);
                }

                function exportToPDF() {
                    alert('Fitur Export PDF sedang dalam pengembangan');
                }

                function exportToCSV() {
                    alert('Fitur Export CSV sedang dalam pengembangan');
                }

                function showLoadingOverlay() {
                    // Pastikan ada elemen dengan id 'loadingOverlay' di HTML
                    const overlay = document.getElementById('loadingOverlay');
                    if (overlay) overlay.classList.remove('hidden');
                }

                function hideLoadingOverlay() {
                    const overlay = document.getElementById('loadingOverlay');
                    if (overlay) overlay.classList.add('hidden');
                }

                function getUrlParam(name) {
                    const urlParams = new URLSearchParams(window.location.search);
                    return urlParams.get(name);
                }

                function printReport() {
                    // Hide non-printable elements
                    const elements = document.querySelectorAll('.no-print, button, .fixed');
                    elements.forEach(el => el.style.display = 'none');

                    window.print();

                    // Restore elements after print
                    setTimeout(() => {
                        elements.forEach(el => el.style.display = '');
                    }, 1000);
                }

                // Export Dropdown Toggle
                document.addEventListener('DOMContentLoaded', function() {
                    const exportBtn = document.getElementById('exportDropdownBtn');
                    const exportDropdown = document.getElementById('exportDropdown');

                    exportBtn.addEventListener('click', function(e) {
                        exportDropdown.classList.toggle('hidden');
                        e.stopPropagation();
                    });

                    document.addEventListener('click', function(e) {
                        if (!exportDropdown.contains(e.target) && !exportBtn.contains(e.target)) {
                            exportDropdown.classList.add('hidden');
                        }
                    });

                    // ... rest of existing JavaScript code
                });

                // ... rest of existing JavaScript functions
            </script>

            <!-- Print Styles -->
            <style>
                @media print {

                    .no-print,
                    button,
                    .fixed {
                        display: none !important;
                    }

                    body {
                        background: white !important;
                        color: black !important;
                    }

                    .dark\:bg-darkbg {
                        background: white !important;
                    }
                }
            </style>
        </div>
    </div>
