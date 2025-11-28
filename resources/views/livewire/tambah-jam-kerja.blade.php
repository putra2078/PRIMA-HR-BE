@section('title', 'Tambah Jam Kerja Utama')

<div class="min-h-screen dark:bg-darkbg ml-64 p-6">
    <div class="w-full mx-auto">
        {{-- Header Section --}}
        <div class="dark:bg-darkbg rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tambah Jam Kerja Utama</h1>

                {{-- Breadcrumb atau info tambahan bisa ditambahkan di sini --}}
                <nav class="text-sm text-gray-500 dark:text-gray-400">
                    <a href="{{ route('kelola-jam-kerja') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">
                        Kelola Jam Kerja
                    </a>
                    <span class="mx-2">/</span>
                    <span class="text-gray-900 dark:text-white">Tambah Baru</span>
                </nav>
            </div>
        </div>

        {{-- Main Form Content --}}
        <div class="dark:bg-darkbg rounded-lg shadow-sm p-6 border border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Form Input Jam Kerja</h3>

            {{-- Display Validation Errors --}}
            @if ($errors->any())
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-md p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-red-400" aria-hidden="true"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800 dark:text-red-400">
                                Terdapat {{ $errors->count() }} error yang harus diperbaiki:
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

            {{-- Success Message (jika ada) --}}
            @if (session('success'))
                <div
                    class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-md p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-400" aria-hidden="true"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800 dark:text-green-400">
                                {{ session('success') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Form untuk menambah jam kerja baru --}}
            <form action="{{ route('create-jam-kerja') }}" method="POST" id="form-jam-kerja" class="space-y-6"
                novalidate>
                @csrf

                {{-- Field Nama Jam Kerja --}}
                <div>
                    <label for="nama_jam_kerja" class="block text-sm font-medium text-gray-700 dark:text-white mb-2">
                        Nama Jam Kerja <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_jam_kerja" id="nama_jam_kerja"
                        placeholder="Masukkan Nama Jam Kerja (contoh: Shift Pagi, Shift Siang, Shift Malam)"
                        value="{{ old('nama_jam_kerja') }}"
                        class="w-full px-3 py-2 border dark:border-gray-600 rounded-md shadow-sm dark:bg-darkbg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-white @error('nama_jam_kerja') border-red-300 @enderror"
                        required maxlength="50">
                    @error('nama_jam_kerja')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Row untuk Input Jam Masuk dan Jam Pulang --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Field Jam Masuk --}}
                    <div>
                        <label for="jam_masuk" class="block text-sm font-medium text-gray-700 dark:text-white mb-2">
                            Jam Masuk <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="time" id="jam_masuk" name="jam_masuk" value="{{ old('jam_masuk') }}"
                                class="w-full px-3 py-2 border dark:border-gray-600 rounded-md shadow-sm dark:bg-darkbg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-white @error('jam_masuk') border-red-300 @enderror"
                                step="60" required>
                            {{-- Icon jam untuk visual indicator --}}
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                {{-- <i class="fas fa-clock text-gray-400" aria-hidden="true"></i> --}}
                            </div>
                        </div>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: HH:MM (24 jam)</p>
                        @error('jam_masuk')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Field Jam Pulang --}}
                    <div>
                        <label for="jam_pulang" class="block text-sm font-medium text-gray-700 dark:text-white mb-2">
                            Jam Pulang <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="time" id="jam_pulang" name="jam_pulang" value="{{ old('jam_pulang') }}"
                                class="w-full px-3 py-2 border dark:border-gray-600 rounded-md shadow-sm dark:bg-darkbg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:text-white @error('jam_pulang') border-red-300 @enderror"
                                step="60" required>
                            {{-- Icon jam untuk visual indicator --}}
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                {{-- <i class="fas fa-clock text-gray-400" aria-hidden="true"></i> --}}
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
                    {{-- Button Cancel - kembali ke halaman kelola jam kerja --}}
                    <a href="{{ route('kelola-jam-kerja') }}"
                        class="px-6 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-white bg-white dark:bg-darkbg hover:bg-gray-50 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                        <span class="flex items-center">
                            <i class="fas fa-times w-4 h-4 mr-2"></i>
                            {{ __('add-employee.cancel') }}
                        </span>
                    </a>

                    {{-- Button Submit - mengirim form untuk menyimpan data --}}
                    <button type="submit"
                        class="px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                        <span class="flex items-center">
                            <i class="fas fa-plus w-4 h-4 mr-2"></i>
                            Tambahkan Jam Kerja
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JavaScript untuk validasi form (optional) --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('form-jam-kerja');
        const jamMasuk = document.getElementById('jam_masuk');
        const jamPulang = document.getElementById('jam_pulang');

        // Validasi jam pulang harus lebih besar dari jam masuk
        jamPulang.addEventListener('change', function() {
            if (jamMasuk.value && jamPulang.value) {
                const masuk = new Date('2000-01-01 ' + jamMasuk.value);
                const pulang = new Date('2000-01-01 ' + jamPulang.value);

                if (pulang <= masuk) {
                    alert('Jam pulang harus lebih besar dari jam masuk');
                    jamPulang.value = '';
                }
            }
        });
    });
</script>
