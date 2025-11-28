<div>
    @section('title', 'Edit Data Karyawan')
    <div class="min-h-screen dark:bg-darkbg py-8 ml-64">
        <div class="w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="dark:bg-darkbg rounded-lg shadow-sm overflow-hidden">
                <!-- Tab Navigation -->
                <div class="border-b border-gray-200">
                    <nav class="flex space-x-8 px-6" aria-label="Tabs">
                        <a href="#" id="tab-personal"
                            class="tab-link border-b-2 border-primary hover:border-primary py-4 px-1 text-sm font-medium text-primary hover:text-primary whitespace-nowrap flex items-center">
                            <i class="fa-solid fa-user text-primary mr-2"></i>
                            {{ __('detail-employee.personal_info') }}
                        </a>
                        {{-- Tab lainnya (profesional, dokumen, akun) --}}
                    </nav>
                </div>

                <!-- Form Content -->
                <div class="p-6">
                    @if (session('success'))
                        <div class="mb-4 p-4 rounded bg-green-100 text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form class="space-y-6" action="{{ route('update-karyawan', $karyawan->id) }}" method="POST"
                        id="form-personal" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Profile Picture Upload -->
                        <div class="mb-8">
                            <label class="block text-sm font-medium text-gray-700 dark:text-white mb-2">
                                {{ __('add-employee.profile-picture') }}
                            </label>
                            <div class="flex items-center">
                                <div class="relative">
                                    <div
                                        class="w-20 h-20 bg-gray-200 rounded-full flex items-center justify-center overflow-hidden">
                                        <img id="preview-foto" src="{{ asset($karyawan->foto) }}"
                                            class="object-cover w-full h-full" />
                                        <svg id="icon-foto"
                                            class="w-8 h-8 text-gray-400 {{ old('foto') ? 'hidden' : '' }}"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <label
                                        class="absolute bottom-0 right-0 dark:bg-darkbg rounded-full p-1 shadow-md border border-gray-300 hover:bg-gray-50 cursor-pointer">
                                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <input type="file" name="foto" id="foto" class="hidden"
                                            accept="image/*" onchange="previewFoto(event)">
                                    </label>
                                </div>
                                @error('foto')
                                    <span class="text-red-500 text-xs ml-4">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- First Row: First Name -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="nama_karyawan"
                                    class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    Nama Lengkap
                                </label>
                                <input type="text" id="nama_karyawan" name="nama_karyawan"
                                    placeholder="Masukkan nama lengkap" value="{{ $karyawan->nama_karyawan }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                @error('nama_karyawan')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="jam_kerja_id"
                                    class="block text-sm font-medium text-gray-700 dark:text-white">
                                    Pilih Jam Kerja Atau Shift
                                </label>
                                <select name="jam_kerja_id" id="jam_kerja_id"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-darkbg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                    <option value="">Pilih Jam Kerja</option>
                                    @foreach ($listJamKerja as $jamKerja)
                                        <option value="{{ $jamKerja->id }}"
                                            {{ old('jam_kerja_id', $karyawan->jam_kerja_id ?? '') == $jamKerja->id ? 'selected' : '' }}>
                                            {{ $jamKerja->nama_jam_kerja }}
                                            ({{ substr($jamKerja->jam_masuk, 0, -3) }} -
                                            {{ substr($jamKerja->jam_pulang, 0, -3) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Second Row: Mobile Number & Email Address -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="no_hp"
                                    class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    Nomor HP Aktif Whatsapp
                                </label>
                                <input type="text" id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx"
                                    value="{{ old('no_hp', $karyawan->no_hp) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                @error('no_hp')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="email"
                                    class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    Email Address
                                </label>
                                <input type="text" id="email" name="email"
                                    value="{{ old('email', $karyawan->email) }}"
                                    placeholder="{{ __('add-employee.email') }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                @error('email')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Third Row: Date of Birth & Place of Birth -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="tgl_lahir"
                                    class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    {{ __('add-employee.birth-date') }}
                                </label>
                                <div class="relative">
                                    <input type="date" id="tgl_lahir" name="tgl_lahir"
                                        value="{{ old('tgl_lahir', $karyawan->tgl_lahir) }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                </div>
                                @error('tgl_lahir')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="tmp_lahir"
                                    class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    Tempat Lahir
                                </label>
                                <input type="text" id="tmp_lahir" name="tmp_lahir" placeholder="Cianjur"
                                    value="{{ old('tmp_lahir', $karyawan->tmp_lahir) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                @error('tmp_lahir')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Fourth Row: Gender & Education -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="jk"
                                    class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    {{ __('add-employee.gender') }}
                                </label>
                                <select id="jk" name="jk"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md dark:bg-darkbg shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                    <option value="">{{ __('add-employee.select-gender') }}</option>
                                    <option value="L"
                                        {{ old('jk', $karyawan->jk ?? '') == 'L' ? 'selected' : '' }}>Laki - Laki
                                    </option>
                                    <option value="P"
                                        {{ old('jk', $karyawan->jk ?? '') == 'P' ? 'selected' : '' }}>Perempuan
                                    </option>
                                </select>
                                @error('jk')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="pendidikan_terkhir"
                                    class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    Pendidikan Terakhir
                                </label>
                                <select id="pendidikan_terkhir" name="pendidikan_terkhir"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-darkbg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                    <option value="">Pilih</option>
                                    <option value="SD/MI"
                                        {{ old('pendidikan_terkhir', $karyawan->pendidikan_terkhir ?? '') == 'SD/MI' ? 'selected' : '' }}>
                                        SD / MI</option>
                                    <option
                                        value="SMP/MTs"{{ old('pendidikan_terkhir', $karyawan->pendidikan_terkhir ?? '') == 'SMP/MTs' ? 'selected' : '' }}>
                                        SMP / MTs</option>
                                    <option
                                        value="SMA/SMK/MA"{{ old('pendidikan_terkhir', $karyawan->pendidikan_terkhir ?? '') == 'SMA/SMK/MA' ? 'selected' : '' }}>
                                        SMA / SMK / MA</option>
                                    <option
                                        value="D1/Diploma 1"{{ old('pendidikan_terkhir', $karyawan->pendidikan_terkhir ?? '') == 'D1/Diploma 1' ? 'selected' : '' }}>
                                        D1 / Diploma 1</option>
                                    <option
                                        value="D2/Diploma 2"{{ old('pendidikan_terkhir', $karyawan->pendidikan_terkhir ?? '') == 'D2/Diploma 2' ? 'selected' : '' }}>
                                        D2 / Diploma 2</option>
                                    <option
                                        value="D3/Diploma 3"{{ old('pendidikan_terkhir', $karyawan->pendidikan_terkhir ?? '') == 'D3/Diploma 3' ? 'selected' : '' }}>
                                        D3 / Diploma 3</option>
                                    <option
                                        value="S1/Sarjana"{{ old('pendidikan_terkhir', $karyawan->pendidikan_terkhir ?? '') == 'S1/Sarjana' ? 'selected' : '' }}>
                                        S1 / Sarjana</option>
                                    <option value="S2/Magister"
                                        {{ old('pendidikan_terkhir', $karyawan->pendidikan_terkhir ?? '') == 'S2/Magister' ? 'selected' : '' }}>
                                        S2 / Magister</option>
                                    <option
                                        value="S3/Doktor"{{ old('pendidikan_terkhir', $karyawan->pendidikan_terkhir ?? '') == 'S3/Doktor' ? 'selected' : '' }}>
                                        S3 / Doktor</option>
                                </select>
                                @error('pendidikan_terkhir')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Address Field -->
                        <div>
                            <label for="alamat"
                                class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                {{ __('add-employee.full-address') }}
                            </label>
                            <textarea id="alamat" name="alamat" rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white"
                                placeholder="Enter full address">{{ old('alamat', $karyawan->alamat) }}</textarea>
                            @error('alamat')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- NIP, Jabatan, Status, Password -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <label for="status"
                                    class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    Status
                                </label>
                                <select id="status" name="status"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-darkbg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                    <option value="">Pilih Status</option>
                                    <option value="Aktif"
                                        {{ old('status', $karyawan->status ?? '') == 'Aktif' ? 'selected' : '' }}>Aktif
                                    </option>
                                    <option value="Resign"
                                        {{ old('status', $karyawan->status ?? '') == 'Resign' ? 'selected' : '' }}>
                                        Resign</option>
                                    <option value="Cuti"
                                        {{ old('status', $karyawan->status ?? '') == 'Cuti' ? 'selected' : '' }}>Cuti
                                    </option>
                                </select>

                                @error('status')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="jabatan_id"
                                    class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    Jabatan
                                </label>
                                <select id="jabatan_id" name="jabatan_id"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-darkbg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                    <option value="">Pilih Jabatan</option>
                                    @foreach ($listJabatan as $id => $jabatan)
                                        <option value="{{ $jabatan->id }}"
                                            {{ old('jabatan_id', $karyawan->jabatan_id ?? '') == $jabatan->id ? 'selected' : '' }}>
                                            {{ $jabatan->nama_jabatan }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('jabatan_id')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="office_id"
                                    class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    Kantor
                                </label>
                                <select id="office_id" name="office_id"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-darkbg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                    <option value="">Pilih Kantor</option>
                                    @foreach ($listOffice as $id => $office)
                                        <option value="{{ $office->id }}"
                                            {{ old('office_id', $karyawan->office_id ?? '') == $office->id ? 'selected' : '' }}>
                                            {{ $office->nama }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('office_id')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="manager"
                                    class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    Manager
                                </label>
                                <select id="manager" name="manager"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-darkbg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                    <option value="">Pilih Manager</option>
                                    @foreach ($listManager as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('manager', $karyawan->manager ?? '') == $item->id ? 'selected' : '' }}>
                                            {{ $item->nama_karyawan }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('manager')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- <div>
                                <label for="nip"
                                    class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    NIP
                                </label>
                                <input type="text" id="nip" name="nip"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                @error('nip')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div> --}}
                        </div>
                        <input type="hidden" name="created_by" value="{{ auth()->id() }}">

                        <!-- Document Upload -->
                        <div class="mt-8">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-6">
                                Upload Dokumen
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Contoh Box Upload -->
                                <!-- CV -->
                                <div
                                    class="border-2 border-dashed border-primary rounded-lg p-6 text-center cursor-pointer hover:bg-purple-50 dark:hover:bg-darkbg/50 transition">
                                    <label for="cv"
                                        class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                        CV
                                    </label>
                                    <label for="cv"
                                        class="flex flex-col items-center justify-center space-y-2 cursor-pointer">
                                        <div class="bg-purple-100 text-primary p-3 rounded-full">
                                            <i class="fa-regular fa-file"></i>
                                        </div>
                                        <p class="text-sm text-gray-700 dark:text-white">
                                            Drag & Drop or
                                            <span class="text-primary font-medium hover:underline">choose file</span>
                                            to upload
                                        </p>
                                        <p class="text-xs text-gray-500">Supported formats: .jpeg, .pdf</p>
                                    </label>
                                    <input id="cv" type="file" name="dokumen[cv]"
                                        class="hidden file-input" accept=".pdf,.jpg,.jpeg,.png">

                                    {{-- Old value / existing file --}}
                                    @if (old('dokumen.cv', $karyawan->cv?->file))
                                        <div
                                            class="mt-2 flex items-center justify-center space-x-2 text-xs text-green-600 font-medium">
                                            <span>File saat ini:</span>
                                            <a href="{{ asset($karyawan->cv->file) }}" target="_blank"
                                                class="flex items-center space-x-1 text-blue-500 hover:underline">
                                                <i class="fas fa-eye"></i>
                                                <span>{{ basename($karyawan->cv->file) }}</span>
                                            </a>
                                        </div>
                                    @endif

                                    <p id="cv-name" class="mt-2 text-xs text-green-600 font-medium hidden"></p>
                                    @error('dokumen.cv')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Ulangi untuk Ijazah, KTP, dll -->
                                <div
                                    class="border-2 border-dashed border-primary rounded-lg p-6 text-center cursor-pointer hover:bg-purple-50 dark:hover:bg-darkbg/50 transition">
                                    <label for="ijazah"
                                        class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                        Foto Copy Ijazah
                                    </label>
                                    <label for="ijazah"
                                        class="flex flex-col items-center justify-center space-y-2 cursor-pointer">
                                        <div class="bg-purple-100 text-primary p-3 rounded-full">
                                            <i class="fa-regular fa-file"></i>
                                        </div>
                                        <p class="text-sm text-gray-700 dark:text-white">
                                            Drag & Drop or <span
                                                class="text-primary font-medium hover:underline">choose file</span>
                                            to upload
                                        </p>
                                        <p class="text-xs text-gray-500">Supported formats: .jpeg, .pdf</p>
                                    </label>
                                    <input id="ijazah" type="file" name="dokumen[ijazah]"
                                        class="hidden file-input" accept=".pdf,.jpg,.jpeg,.png">
                                    @if (old('dokumen.ijazah', $karyawan->ijazah?->file))
                                        <div
                                            class="mt-2 flex items-center justify-center space-x-2 text-xs text-green-600 font-medium">
                                            <span>File saat ini:</span>
                                            <a href="{{ asset($karyawan->ijazah->file) }}" target="_blank"
                                                class="flex items-center space-x-1 text-blue-500 hover:underline">
                                                <i class="fas fa-eye"></i>
                                                <span>{{ basename($karyawan->ijazah->file) }}</span>
                                            </a>
                                        </div>
                                    @endif


                                    <p id="ijazah-name" class="mt-2 text-xs text-green-600 font-medium hidden"></p>
                                    @error('ijazah')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Ulangi untuk Ijazah, KTP, dll -->
                                <div
                                    class="border-2 border-dashed border-primary rounded-lg p-6 text-center cursor-pointer hover:bg-purple-50 dark:hover:bg-darkbg/50 transition">
                                    <label for="ktp"
                                        class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                        Foto Copy KTP
                                    </label>
                                    <label for="ktp"
                                        class="flex flex-col items-center justify-center space-y-2 cursor-pointer">
                                        <div class="bg-purple-100 text-primary p-3 rounded-full">
                                            <i class="fa-regular fa-file"></i>
                                        </div>
                                        <p class="text-sm text-gray-700 dark:text-white">
                                            Drag & Drop or <span
                                                class="text-primary font-medium hover:underline">choose file</span>
                                            to upload
                                        </p>
                                        <p class="text-xs text-gray-500">Supported formats: .jpeg, .pdf</p>
                                    </label>
                                    <input id="ktp" type="file" name="dokumen[ktp]"
                                        class="hidden file-input" accept=".pdf,.jpg,.jpeg,.png">
                                    @if (old('dokumen.ktp', $karyawan->ktp?->file))
                                        <div
                                            class="mt-2 flex items-center justify-center space-x-2 text-xs text-green-600 font-medium">
                                            <span>File saat ini:</span>
                                            <a href="{{ asset($karyawan->ktp->file) }}" target="_blank"
                                                class="flex items-center space-x-1 text-blue-500 hover:underline">
                                                <i class="fas fa-eye"></i>
                                                <span>{{ basename($karyawan->ktp->file) }}</span>
                                            </a>
                                        </div>
                                    @endif


                                    <p id="ktp-name" class="mt-2 text-xs text-green-600 font-medium hidden"></p>
                                    @error('dokumen.ktp')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Ulangi untuk Ijazah, KTP, dll -->
                                <div
                                    class="border-2 border-dashed border-primary rounded-lg p-6 text-center cursor-pointer hover:bg-purple-50 dark:hover:bg-darkbg/50 transition">
                                    <label for="skck"
                                        class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                        SKCK
                                    </label>
                                    <label for="skck"
                                        class="flex flex-col items-center justify-center space-y-2 cursor-pointer">
                                        <div class="bg-purple-100 text-primary p-3 rounded-full">
                                            <i class="fa-regular fa-file"></i>
                                        </div>
                                        <p class="text-sm text-gray-700 dark:text-white">
                                            Drag & Drop or <span
                                                class="text-primary font-medium hover:underline">choose file</span>
                                            to upload
                                        </p>
                                        <p class="text-xs text-gray-500">Supported formats: .jpeg, .pdf</p>
                                    </label>
                                    <input id="skck" type="file" name="dokumen[skck]"
                                        class="hidden file-input" accept=".pdf,.jpg,.jpeg,.png">
                                    @if (old('dokumen.skck', $karyawan->skck?->file))
                                        <div
                                            class="mt-2 flex items-center justify-center space-x-2 text-xs text-green-600 font-medium">
                                            <span>File saat ini:</span>
                                            <a href="{{ asset($karyawan->skck->file) }}" target="_blank"
                                                class="flex items-center space-x-1 text-blue-500 hover:underline">
                                                <i class="fas fa-eye"></i>
                                                <span>{{ basename($karyawan->skck->file) }}</span>
                                            </a>
                                        </div>
                                    @endif


                                    <p id="skck-name" class="mt-2 text-xs text-green-600 font-medium hidden"></p>
                                    @error('dokumen.skck')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                        </div>


                        <!-- Action Buttons -->
                        <div class="flex justify-end space-x-4 pt-6">
                            <button type="button"
                                class="px-6 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium dark:text-white dark:bg-darkbg hover:bg-gray-50 dark:hover:bg-blue-950 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                onclick="window.location.reload()">
                                {{ __('add-employee.cancel') }}
                            </button>
                            <button type="submit"
                                class="px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Simpan
                            </button>
                        </div>
                    </form>

                    <script>
                        function previewFoto(event) {
                            const input = event.target;
                            const preview = document.getElementById('preview-foto');
                            const icon = document.getElementById('icon-foto');
                            if (input.files && input.files[0]) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    preview.src = e.target.result;
                                    preview.classList.remove('hidden');
                                    icon.classList.add('hidden');
                                }
                                reader.readAsDataURL(input.files[0]);
                            } else {
                                preview.classList.add('hidden');
                                icon.classList.remove('hidden');
                            }
                        }
                    </script>
                    <script>
                        function showTab(id) {
                            // Sembunyikan semua tab
                            const allTabs = document.querySelectorAll('.tab-content');
                            allTabs.forEach(tab => {
                                tab.style.display = 'none';
                            });

                            // Tampilkan tab yang dipilih
                            const activeTab = document.getElementById(id);
                            if (activeTab) {
                                activeTab.style.display = 'block';
                            }
                        }
                    </script>

                    <script>
                        document.addEventListener("DOMContentLoaded", () => {
                            // ambil semua input file
                            document.querySelectorAll(".file-input").forEach(input => {
                                input.addEventListener("change", (e) => {
                                    const file = e.target.files[0];
                                    if (file) {
                                        const preview = document.getElementById(`${e.target.id}-name`);
                                        if (preview) {
                                            preview.textContent = `File baru dipilih: ${file.name}`;
                                            preview.classList.remove("hidden");
                                        }
                                    }
                                });
                            });
                        });
                    </script>

                </div>
            </div>
        </div>
    </div>
</div>
