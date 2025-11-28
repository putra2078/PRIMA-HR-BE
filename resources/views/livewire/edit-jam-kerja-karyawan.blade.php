<div>
    @section('title', 'Input Jam Kerja')
    <div class="min-h-screen dark:bg-darkbg ml-64 p-6">
        <div class="w-full mx-auto">
            {{-- Header --}}
            <div class="dark:bg-darkbg rounded-lg shadow-sm p-6 mb-6">
                <div class="flex justify-between items-center mb-6">
                    {{-- Search Bar --}}
                    <div class="relative flex-1 max-w-md">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" placeholder="{{ __('all-employee.search') }}"
                            class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 dark:bg-darkbg placeholder-gray-500 dark:text-white focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
            </div>

            <!-- Main Content with Form and Table Side by Side -->
            <div class="grid grid-cols-1 lg:grid-cols-1 gap-6 border-1 dark:border-white border-gray-200 rounded-lg">
                <!-- Left Side - Form -->
                <div class="dark:bg-darkbg rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Form Input Jam kerja</h3>

                    @if (session('success'))
                        <div class="mb-4 p-4 rounded bg-green-100 text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form class="space-y-6" action="{{ route('update-jam-kerja-karyawan', $jamKerjaKaryawan->id) }}" method="POST"
                        id="form-personal" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Profile Picture Upload -->

                        <!-- First Row: First Name -->
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label for="jam_kerja_id"
                                    class="block text-sm font-medium text-gray-700 dark:text-white">
                                    Pilih Jam Kerja Atau Shift
                                </label>
                                <select name="jam_kerja_id" id="jam_kerja_id"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-darkbg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                    <option value="">Pilih Jam Kerja</option>
                                    @foreach ($listJamKerja as $shift)
                                        <option value="{{ $shift->id }}" {{ $shift->id == $jamKerjaKaryawan->jam_kerja_id ? 'selected' : '' }}>
                                            {{ $shift->nama_jam_kerja }}
                                            ({{ substr($shift->jam_masuk, 0, -3) }} -
                                            {{ substr($shift->jam_pulang, 0, -3) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Third Row: Date of Birth & Place of Birth -->
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label for="tanggal"
                                    class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    Tanggal
                                </label>
                                <div class="relative">
                                    <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $jamKerjaKaryawan->tanggal) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                    <div
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                        <i class="fa-regular fa-calendar dark:text-gray-400"></i>
                                    </div>
                                </div>
                                @error('tanggal')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                            
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-end space-x-4 pt-6">
                            <a href="{{ route('input-jam-kerja', $jamKerjaKaryawan->karyawan_id) }}"
                                class="px-6 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium dark:text-white dark:bg-darkbg hover:bg-gray-50 dark:hover:bg-blue-950 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                onclick="window.location.reload()">
                                {{ __('add-employee.cancel') }}
                            </a>
                            <button type="submit"
                                class="px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Simpan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
