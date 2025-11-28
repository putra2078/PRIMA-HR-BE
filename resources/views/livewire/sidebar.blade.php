<div>

    <div class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg dark:bg-darkbg ">
        <!-- Logo -->
        <div class="flex items-center h-16 px-6 rounded-lg">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-sm">H</span>
                </div>
                <span class="text-xl font-bold text-gray-800 dark:text-white">HRMS</span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="mt-2 p-2" x-data="{ 
        open: {
            verif: {{ request()->is('pengajuan-lembur') || request()->is('pengajuan-absen') || request()->is('attendance') ? 'true' : 'false' }},
            rekap: {{ request()->is('rekap-lembur') || request()->is('rekap-absen') ? 'true' : 'false' }},
            dept: {{ request()->is('kelola-divisi') || request()->is('kelola-jabatan') ? 'true' : 'false' }},
            karyawan: {{ request()->is('all-employee') || request()->is('holidays') || request()->is('kelola-jam-kerja') || request()->is('kelola-kantor') ? 'true' : 'false' }}
        } 
        }">
            <div class="px-3">
                <!-- Dashboard -->
                <a href="/dashboard"
                    class="flex items-center px-3 py-2 {{ request()->is('dashboard') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }} dark:hover:bg-primary dark:text-white rounded-lg mb-1">
                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                        </path>
                    </svg>
                    Dashboard
                </a>

                <!-- VERIF -->
                <button @click="open.verif = !open.verif"
                    class="flex items-center justify-between w-full px-3 py-2 text-gray-600 hover:bg-gray-50 dark:hover:bg-primary dark:text-white rounded-lg mb-1">
                    <span><i class="fa-solid fa-check mr-3"></i> Verifikasi</span>
                    <i :class="open.verif ? 'fa-chevron-up' : 'fa-chevron-down'" class="fa-solid"></i>
                </button>
                <div x-show="open.verif" class="ml-6 space-y-1">
                    <a wire:navigate href="/pengajuan-lembur"
                        class="block px-3 py-2 text-sm {{ request()->is('pengajuan-lembur') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg">Pengajuan Lembur</a>
                    <a href="/pengajuan-absen"
                        class="block px-3 py-2 text-sm {{ request()->is('pengajuan-absen') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg">Pengajuan Absen</a>
                    <a href="/attendance"
                        class="block px-3 py-2 text-sm {{ request()->is('attendance') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg">Presensi</a>
                </div>

                <!-- REKAP -->
                <button @click="open.rekap = !open.rekap"
                    class="flex items-center justify-between w-full px-3 py-2 text-gray-600 hover:bg-gray-50 dark:hover:bg-primary dark:text-white rounded-lg mb-1">
                    <span><i class="fa-solid fa-book mr-3"></i> Rekap</span>
                    <i :class="open.rekap ? 'fa-chevron-up' : 'fa-chevron-down'" class="fa-solid"></i>
                </button>
                <div x-show="open.rekap" class="ml-6 space-y-1">
                    <a href="/rekap-lembur"
                        class="block px-3 py-2 text-sm {{ request()->is('rekap-lembur') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg">Rekap Lembur</a>
                    <a href="/rekap-absen"
                        class="block px-3 py-2 text-sm {{ request()->is('rekap-absen') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg">Rekap Absen</a>
                </div>

                <!-- DEPARTEMEN -->
                <button @click="open.dept = !open.dept"
                    class="flex items-center justify-between w-full px-3 py-2 text-gray-600 hover:bg-gray-50 dark:hover:bg-primary dark:text-white rounded-lg mb-1">
                    <span><i class="fa-solid fa-list mr-3"></i> Departemen</span>
                    <i :class="open.dept ? 'fa-chevron-up' : 'fa-chevron-down'" class="fa-solid"></i>
                </button>
                <div x-show="open.dept" class="ml-6 space-y-1">
                    <a href="/kelola-divisi"
                        class="block px-3 py-2 text-sm {{ request()->is('kelola-divisi') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg">Kelola Divisi</a>
                    <a href="/kelola-jabatan"
                        class="block px-3 py-2 text-sm {{ request()->is('kelola-jabatan') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg">Kelola Jabatan</a>
                </div>

                <!-- KELOLA KARYAWAN -->
                <button @click="open.karyawan = !open.karyawan"
                    class="flex items-center justify-between w-full px-3 py-2 text-gray-600 hover:bg-gray-50 dark:hover:bg-primary dark:text-white rounded-lg mb-1">
                    <span><i class="fa-solid fa-users mr-3"></i> Kelola Karyawan</span>
                    <i :class="open.karyawan ? 'fa-chevron-up' : 'fa-chevron-down'" class="fa-solid"></i>
                </button>
                <div x-show="open.karyawan" class="ml-6 space-y-1">
                    <a href="/all-employee"
                        class="block px-3 py-2 text-sm {{ request()->is('all-employee') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg">Daftar Karyawan</a>
                    <a href="/holidays"
                        class="block px-3 py-2 text-sm {{ request()->is('holidays') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg">Hari Libur</a>
                    <a href="/kelola-jam-kerja"
                        class="block px-3 py-2 text-sm {{ request()->is('kelola-jam-kerja') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg">Jam Kerja</a>
                    <a href="/kelola-kantor"
                        class="block px-3 py-2 text-sm {{ request()->is('kelola-kantor') ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }} rounded-lg">Kantor</a>
                </div>
            </div>
        </nav>

<!-- Tambahkan Alpine.js -->
{{-- <script src="//unpkg.com/alpinejs" defer></script> --}}

        {{-- <div class="fixed bottom-6 left-6" x-on:click="darkMode = !darkMode">
            <button
                class="flex items-center space-x-2 dark:bg-darkbg shadow-md border-2 border-gray-5persen rounded-full px-4 py-2 hover:shadow-xl transition-shadow">
                <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"
                        clip-rule="evenodd"></path>
                </svg>
                <span class="text-sm text-gray-600">Light</span>

                <div class="w-6 h-3 bg-gray-200 rounded-full relative shadow-sm  border-grayColor">
                    <div class="w-3 h-3 dark:bg-white bg-darkbg rounded-full absolute  top-0 shadow-sm border border-grayColor "
                        x-bind:class="darkMode ? 'right-0' : 'left-0'"></div>
                </div>

                <span class="text-sm text-gray-400">Dark</span>
            </button>
        </div> --}}
    </div>
</div>
</div>
