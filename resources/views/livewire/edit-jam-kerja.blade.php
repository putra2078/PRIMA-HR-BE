@section('title', 'Edit Jam Kerja Utama')

<div class="min-h-screen dark:bg-darkbg ml-64 p-6">
    <div class="w-full mx-auto">
        {{-- Header Section --}}
        <div class="dark:bg-darkbg rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Jam Kerja Utama</h1>
            </div>
        </div>

        {{-- Main Form Content --}}
        <div class="dark:bg-darkbg rounded-lg shadow-sm p-6 border border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Form Input Jam Kerja</h3>

            {{-- Display Validation Errors --}}
            @if ($errors->any())
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-md p-4 mb-6">
                    <div class="flex">
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800 dark:text-red-400">
                                Terdapat {{ $errors->count() }} error:
                            </h3>
                            <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('update-jam-kerja-utama', $jamKerja->id) }}" method="POST" id="form-jam-kerja"
                class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Nama Jam Kerja Field --}}
                <div>
                    <label for="nama_jam_kerja" class="block text-sm font-medium text-gray-700 dark:text-white mb-2">
                        Nama Jam Kerja <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_jam_kerja" id="nama_jam_kerja"
                        placeholder="Masukkan Nama Jam Kerja (contoh: Shift Pagi, Shift Malam)"
                        value="{{ old('nama_jam_kerja', $jamKerja->nama_jam_kerja) }}"
                        class="w-full px-3 py-2 border dark:border-gray-600 rounded-md shadow-sm dark:bg-darkbg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-white @error('nama_jam_kerja') border-red-300 @enderror"
                        required>
                    @error('nama_jam_kerja')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Time Fields Row --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Jam Masuk Field --}}
                    <div>
                        <label for="jam_masuk" class="block text-sm font-medium text-gray-700 dark:text-white mb-2">
                            Jam Masuk <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="time" id="jam_masuk" name="jam_masuk"
                                value="{{ old('jam_masuk', $jamKerja->jam_masuk ? \Carbon\Carbon::createFromFormat('H:i:s', $jamKerja->jam_masuk)->format('H:i') : '') }}"
                                class="w-full px-3 py-2 border dark:border-gray-600 rounded-md shadow-sm dark:bg-darkbg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-white @error('jam_masuk') border-red-300 @enderror"
                                step="60" required>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: HH:MM (24 jam)</p>
                        @error('jam_masuk')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jam Pulang Field --}}
                    <div>
                        <label for="jam_pulang" class="block text-sm font-medium text-gray-700 dark:text-white mb-2">
                            Jam Pulang <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="time" id="jam_pulang" name="jam_pulang"
                                value="{{ old('jam_pulang', $jamKerja->jam_pulang ? \Carbon\Carbon::createFromFormat('H:i:s', $jamKerja->jam_pulang)->format('H:i') : '') }}"
                                class="w-full px-3 py-2 border dark:border-gray-600 rounded-md shadow-sm dark:bg-darkbg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-white @error('jam_pulang') border-red-300 @enderror"
                                step="60" required>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: HH:MM (24 jam)</p>
                        @error('jam_pulang')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('kelola-jam-kerja') }}"
                        class="px-6 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-white bg-white dark:bg-darkbg hover:bg-gray-50 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                        {{ __('add-employee.cancel') }}
                    </a>
                    <button type="submit"
                        class="px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Perubahan
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
