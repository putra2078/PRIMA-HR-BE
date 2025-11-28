<div>
    @section('title', 'Dashboard')
    <div class="min-h-screen bg-white dark:bg-darkbg">
        <!-- Main Content -->
        <div class="ml-64">
            <!-- Dashboard Content -->
            <main class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                    <!-- Left Column - Stats and Charts -->
                    <div class="lg:col-span-3 space-y-6">
                        <!-- Stats Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <!-- Total pengajuan absen pending -->
                            <div class="p-5 bg-white dark:bg-darkbg rounded-xl shadow-md dark:shadow-lg shadow-gray-200 dark:shadow-gray-900/40 border border-gray-200 dark:border-gray-700 flex flex-col gap-5 ">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-white">Pengajuan Absensi Pending</p>
                                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalPengajuanAbsensi }}</p>
                                    </div>
                                    <div class="text-green-500 text-xs font-medium ">+4%</div>
                                </div>
                                <hr class="my-2 dark:text-white">
                                <a href="{{ route('pengajuan-absen') }}">
                                    <div class="flex justify-between items-center">
                                    <p class="text-s text-gray-500 dark:text-white">Lihat Semua</p>
                                    <i class="fa-solid fa-arrow-right text-white"></i>
                                </div>
                                </a>
                            </div>

                            <!-- total lembur pending -->
                            <div class="p-5 bg-white dark:bg-darkbg rounded-xl shadow-md dark:shadow-lg shadow-gray-200 dark:shadow-gray-900/40 border border-gray-200 dark:border-gray-700 flex flex-col gap-5">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-white">Pengajuan Lembur Pending</p>
                                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalPengajuanLembur }}</p>
                                    </div>
                                    <div class="text-green-500 text-xs font-medium">+4%</div>
                                </div>
                                <hr class="my-2 dark:text-white">
                                <a href="{{ route('pengajuan-lembur') }}">
                                    <div class="flex justify-between items-center">
                                    <p class="text-s text-gray-500 dark:text-white">Lihat Semua</p>
                                    <i class="fa-solid fa-arrow-right text-white"></i>
                                </div>
                                </a>
                            </div>

                            <!-- jumlah jabatan-->
                            <div class="p-5 bg-white dark:bg-darkbg rounded-xl shadow-md dark:shadow-lg shadow-gray-200 dark:shadow-gray-900/40 border border-gray-200 dark:border-gray-700 flex flex-col gap-5">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-white">Jumlah Jabatan</p>
                                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalDivisi }}</p>
                                    </div>
                                    <div class="text-red-500 text-xs font-medium">-4%</div>
                                </div>
                                <hr class="my-2 dark:text-white">
                                <a href="{{ route('kelola-jabatan') }}">
                                    <div class="flex justify-between items-center">
                                    <p class="text-s text-gray-500 dark:text-white">Lihat Semua</p>
                                    <i class="fa-solid fa-arrow-right text-white"></i>
                                </div>
                                </a>
                            </div>

                            <!-- Total Karyawan -->
                            <div class="p-5 bg-white dark:bg-darkbg rounded-xl shadow-md dark:shadow-lg shadow-gray-200 dark:shadow-gray-900/40 border border-gray-200 dark:border-gray-700 flex flex-col gap-5">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-white">Jumlah Karyawan</p>
                                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalKaryawan }}</p>
                                    </div>
                                    <div class="text-green-500 text-xs font-medium">+4%</div>
                                </div>
                                <hr class="my-2 dark:text-white">
                                <a href="{{ route('all-employee') }}">
                                    <div class="flex justify-between items-center">
                                    <p class="text-s text-gray-500 dark:text-white">Lihat Semua</p>
                                    <i class="fa-solid fa-arrow-right text-white"></i>
                                </div>
                                </a>
                            </div>
                        </div>

                        <!-- Attendance Overview Table -->
                        @livewire('page.dashboard.attendance-table')
                    </div>

                    <!-- Right Column - Calendar and Schedule -->
                    <div class="space-y-6">
                        <!-- Calendar -->
                        @livewire('page.dashboard.kalender')
                        

                        <!-- Schedule Events -->
                        {{-- <div class="bg-white rounded-lg p-6 shadow-sm dark:bg-darkbg dark:shadow-white">
                            <div class="space-y-4">
                                <!-- Wednesday Schedule -->
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="text-sm font-medium dark:text-white">{{ __('dashboard.wednesday') }}, 05 July 2023</h4>
                                        <button class="p-1 rounded hover:bg-gray-100">
                                            <svg class="w-4 h-4 text-gray-400" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z">
                                                </path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="space-y-3">
                                        <div class="flex items-center space-x-3 p-3 bg-purple-50 rounded-lg dark:bg-gray-5persen">
                                            <div class="w-2 h-8 bg-purple-600 rounded"></div>
                                            <div class="flex-1">
                                                <p class="text-sm font-medium dark:text-white">09:30</p>
                                                <p class="text-sm text-gray-600">Product Task Review</p>
                                                <p class="text-xs text-gray-500">Magento Developer</p>
                                            </div>
                                        </div>

                                        <div class="flex items-center space-x-3 p-3 bg-blue-50 rounded-lg dark:bg-gray-5persen">
                                            <div class="w-2 h-8 bg-blue-600 rounded"></div>
                                            <div class="flex-1">
                                                <p class="text-sm font-medium dark:text-white">12:00</p>
                                                <p class="text-sm text-gray-600">Resume Review</p>
                                                <p class="text-xs text-gray-500">Sales Manager</p>
                                            </div>
                                        </div>

                                        <div class="flex items-center space-x-3 p-3 bg-green-50 rounded-lg dark:bg-gray-5persen">
                                            <div class="w-2 h-8 bg-green-600 rounded"></div>
                                            <div class="flex-1">
                                                <p class="text-sm font-medium dark:text-white">01:30</p>
                                                <p class="text-sm text-gray-600">Final HR Round</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Thursday Schedule -->
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="text-sm font-medium dark:text-white">{{ __('dashboard.thursday') }}, 07 July 2023</h4>
                                        <button class="p-1 rounded hover:bg-gray-100">
                                            <svg class="w-4 h-4 text-gray-400" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z">
                                                </path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="space-y-3">
                                        <div class="flex items-center space-x-3 p-3 bg-yellow-50 rounded-lg dark:bg-gray-5persen">
                                            <div class="w-2 h-8 bg-yellow-600 rounded"></div>
                                            <div class="flex-1">
                                                <p class="text-sm font-medium dark:text-white">09:30</p>
                                                <p class="text-sm text-gray-600">Product Task Review</p>
                                                <p class="text-xs text-gray-500">Front and Developer</p>
                                            </div>
                                        </div>

                                        <div class="flex items-center space-x-3 p-3 bg-red-50 rounded-lg dark:bg-gray-5persen">
                                            <div class="w-2 h-8 bg-red-600 rounded"></div>
                                            <div class="flex-1">
                                                <p class="text-sm font-medium dark:text-white">11:00</p>
                                                <p class="text-sm text-gray-600">TL Meeting</p>
                                                <p class="text-xs text-gray-500">React JS</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </main>
        </div>
    </div>


</div>
