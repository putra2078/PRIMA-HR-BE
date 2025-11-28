<div>
    @section('title', 'Detail Karyawan')
    {{-- Profile Detail Container --}}
    <div class="dark:bg-darkbg min-h-screen ml-64 p-6">
        <div class="w-full mx-auto">
            {{-- Header Section --}}
            <div class="dark:bg-darkbg px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <img src="{{ $dataKaryawan->foto && file_exists(public_path($dataKaryawan->foto)) ? asset($dataKaryawan->foto) : asset('images/default-profile-image.png') }}"
                            class="h-10 w-10 rounded-full object-cover" onerror="this.onerror=null;this.src='{{ asset('images/default-profile-image.png') }}';">
                        <div>
                            <h1 class="text-2xl font-semibold dark:text-white">{{ $dataKaryawan->nama_karyawan }}</h1>
                            <div class="flex items-center space-x-1 dark:text-gray-300 mt-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2M8 6v10a2 2 0 002 2h4a2 2 0 002-2V6">
                                    </path>
                                </svg>
                                <span class="text-sm">{{ $dataKaryawan->jabatan['nama_jabatan'] }}</span>
                            </div>
                            <div class="flex items-center space-x-1 dark:text-gray-300 mt-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <span class="text-sm">{{ $dataKaryawan->email }}</span>
                            </div>
                        </div>
                    </div>
                    <a href="/input-jam-kerja/{{ $dataKaryawan->id }}"
                        class="bg-primary hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                        <span>Input Jam Kerja</span>
                    </a>
                </div>
            </div>

            {{-- Navigation Tabs --}}
            <div class="flex dark:bg-darkbg border-b border-gray-200">
                <div class="flex space-x-8 px-6">
                    <a href=""
                        class="tab-link dark:text-white hover:text-primary px-4 py-3 flex items-center space-x-2 border-b-2" id="tab-personal">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span>@lang('detail-employee.personal_info')</span>
                    </a>
                    <a href=""
                        class="tab-link dark:text-white hover:text-primary px-4 py-3 flex items-center space-x-2 border-b-2" id="tab-professional">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2M8 6v10a2 2 0 002 2h4a2 2 0 002-2V6">
                            </path>
                        </svg>
                        <span>@lang('detail-employee.professional_info')</span>
                    </a>
                    <a href=""
                        class="tab-link dark:text-white hover:text-primary px-4 py-3 flex items-center space-x-2 border-b-2" id="tab-documents">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <span>@lang('detail-employee.documents')</span>
                    </a>
                </div>
            </div>

            {{-- Main Content Area --}}
            <div class="flex">
                {{-- Sidebar --}}
                <div class="w-64 dark:bg-darkbg border-r border-gray-200 min-h-screen">
                    <nav class="py-4 w-full">
                        <button
                            class="flex items-center w-full space-x-3 px-6 py-3 text-white bg-primary rounded-t-lg">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path>
                            </svg>
                            <span>@lang('detail-employee.profile')</span>
                        </button>
                        <a href="{{ route('rekap-absen', ['employee_id' => $dataKaryawan->id]) }}" class="flex items-center w-full space-x-3 px-6 py-3 dark:text-white dark:hover:bg-blue-950">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                                </path>
                            </svg>
                            <span>@lang('detail-employee.attendance')</span>
                        </a>
                        {{-- <a href="/leave"
                            class="flex items-center w-full space-x-3 px-6 py-3 dark:text-white dark:hover:bg-blue-950 ">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            <span>@lang('detail-employee.leave')</span>
                        </a> --}}
                    </nav>
                </div>

                
                {{-- Content Personal --}}
                <div class="flex-1 p-6" id="form-personal">
                    <div class="grid grid-cols-2 gap-8">
                        {{-- Left Column --}}
                        <div class="space-y-6">
                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('detail-employee.first_name') }}</label>
                                <p class="dark:text-white font-medium py-2">{{ $nama_depan }}</p>
                            </div>

                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('detail-employee.mobile') }}</label>
                                <p class="dark:text-white font-medium py-2">{{ $dataKaryawan->no_hp }}</p>
                            </div>

                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('detail-employee.date-of-birth') }}</label>
                                <p class="dark:text-white font-medium py-2">{{ $dataKaryawan->tgl_lahir }}</p>
                            </div>

                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('detail-employee.gender') }}</label>
                                <p class="dark:text-white font-medium py-2">{{ $gender }}</p>
                            </div>

                            {{-- <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('detail-employee.state') }}</label>
                                <p class="dark:text-white font-medium py-2">United State</p>
                            </div> --}}
                        </div>

                        {{-- Right Column --}}
                        <div class="space-y-6">
                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('detail-employee.last_name') }}</label>
                                <p class="dark:text-white font-medium py-2">{{ $nama_belakang }}</p>
                            </div>

                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('detail-employee.email-address') }}</label>
                                <p class="dark:text-white font-medium py-2">{{ $dataKaryawan->email }}</p>
                            </div>

                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">Tempat Lahir</label>
                                <p class="dark:text-white font-medium py-2">{{ $dataKaryawan->tmp_lahir }}</p>
                            </div>

                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('detail-employee.address') }}</label>
                                <p class="dark:text-white font-medium py-2">{{ $dataKaryawan->alamat }}</p>
                            </div>

                        </div>
                    </div>
                </div> {{-- End Content Personal --}}
                

                {{-- Content Professional --}}
                <div class="flex-1 p-6 hidden" id="form-professional">
                    <div class="grid grid-cols-2 gap-8">
                        {{-- Left Column --}}
                        <div class="space-y-6">
                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">NIP</label>
                                <p class="dark:text-white font-medium py-2">{{ $dataKaryawan->nip }}</p>
                            </div>

                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">Pendidikan Terakhir</label>
                                <p class="dark:text-white font-medium py-2">{{ $dataKaryawan->pendidikan_terkhir }}</p>
                            </div>

                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('detail-employee.department') }}</label>
                                <p class="dark:text-white font-medium py-2">{{ $dataKaryawan->jabatan->divisi->nama_divisi }}</p>
                            </div>

                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">Jam Kerja</label>
                                <p class="dark:text-white font-medium py-2">{{ $jamKerja->nama_jam_kerja }} ({{ substr($jamKerja->jam_masuk, 0, -3) }} - {{ substr($jamKerja->jam_pulang, 0, -3) }})</p>
                            </div>

                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">Manager / Superior</label>
                                <p class="dark:text-white font-medium py-2">{{ $manager->nama_karyawan ?? "" }}</p>
                            </div>

                            {{-- <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('detail-employee.office-location') }}</label>
                                <p class="dark:text-white font-medium py-2">2464 Royal Ln, Mesa, New Jersey</p>
                            </div> --}}
                        </div>

                        {{-- Right Column --}}
                        <div class="space-y-6">
                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('detail-employee.username') }}</label>
                                <p class="dark:text-white font-medium py-2">{{ $dataKaryawan->nip }}</p>
                            </div>

                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('detail-employee.email-address') }}</label>
                                <p class="dark:text-white font-medium py-2">{{ $dataKaryawan->email }}</p>
                            </div>

                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">Jabatan</label>
                                <p class="dark:text-white font-medium py-2">{{ $dataKaryawan->jabatan['nama_jabatan'] }}</p>
                            </div>

                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">{{ __('detail-employee.joining-date') }}</label>
                                <p class="dark:text-white font-medium py-2">{{ $dataKaryawan->tgl_masuk }}</p>
                            </div>

                            <div class="border-b border-gray-200">
                                <label class="block text-sm font-medium text-gray-500 mb-1">Kantor</label>
                                <p class="dark:text-white font-medium py-2">{{ $dataKaryawan->office->nama }}</p>
                            </div>

                        </div>
                    </div>
                </div> {{-- End Professional Content --}}
                

                {{-- Content Documents --}}
<div class="flex-1 p-6 hidden" id="form-documents">
    <div class="grid grid-cols-2 gap-8">

        @foreach (['cv', 'ktp', 'ijazah', 'skck'] as $docType)
            @php
                $doc = $dataKaryawan->dokumen->firstWhere('nama_dokumen', $docType);
            @endphp

            <div class="border border-gray-200 rounded-lg flex items-center justify-between">
                <p class="dark:text-white font-medium p-4">{{ $docType }}</p>
                <div class="flex items-center space-x-2 pr-4">
                    {{-- Eye Icon --}}
                    @if ($doc)
                        <a href="{{ asset($doc->file) }}" target="_blank" class="text-gray-500 hover:text-primary">
                            <i class="fas fa-eye w-5 h-5"></i>
                        </a>
                        {{-- Download Icon --}}
                        <a href="{{ asset($doc->file) }}" download class="text-gray-500 hover:text-primary">
                            <i class="fas fa-download w-5 h-5"></i>
                        </a>
                    @else
                        <span class="text-xs text-red-500">Belum ada file</span>
                    @endif
                </div>
            </div>
        @endforeach

    </div>
</div>
{{-- End Documents Content --}}


            </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Tab configuration
        const tabs = ['personal', 'professional', 'documents', 'account'];
        let currentTab = 0;

        // Helper functions
        function setActiveTab(index) {
            document.querySelectorAll('.tab-link').forEach(el => {
                el.classList.remove('border-indigo-500', 'text-indigo-600');
                el.classList.add('border-transparent', 'dark:text-white');
            });

            const activeTab = document.getElementById(`tab-${tabs[index]}`);
            if (activeTab) {
                activeTab.classList.add('border-indigo-500', 'text-indigo-600');
                activeTab.classList.remove('border-transparent', 'dark:text-white');
            }
        }

        function showForm(index) {
            // Hide all forms
            tabs.forEach(tab => {
                const form = document.getElementById(`form-${tab}`);
                if (form) form.classList.add('hidden');
            });

            // Show current form
            const currentForm = document.getElementById(`form-${tabs[index]}`);
            if (currentForm) currentForm.classList.remove('hidden');

            setActiveTab(index);
            currentTab = index;
        }

        // Toggle main container visibility
        function toggleContainer(show) {
            const container = document.querySelector('.bg-white.min-h-screen.ml-64.p-6');
            if (container) {
                if (show) {
                    container.classList.remove('hidden');
                } else {
                    container.classList.add('hidden');
                }
            }
        }

        // Example: Hide container on button click (add your own trigger)
        // document.getElementById('hide-btn').addEventListener('click', () => toggleContainer(false));
        // document.getElementById('show-btn').addEventListener('click', () => toggleContainer(true));

        // Initialize - show first tab and container
        showForm(0);
        toggleContainer(true);

        // Tab click handlers
        tabs.forEach((tab, index) => {
            const tabElement = document.getElementById(`tab-${tab}`);
            if (tabElement) {
                tabElement.addEventListener('click', function(e) {
                    e.preventDefault();
                    showForm(index);
                });
            }
        });

        // Navigation button handlers
        function handleNavigation(direction) {
            const nextIndex = currentTab + direction;
            if (nextIndex >= 0 && nextIndex < tabs.length) {
                showForm(nextIndex);
            }
        }

        // Expose toggleContainer to global for external use if needed
        window.toggleEmployeeContainer = toggleContainer;
    });
</script>