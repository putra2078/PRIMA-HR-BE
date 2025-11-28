<div>
    @section('title', 'Kelola Jam Kerja')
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
                        <input wire:model.live="search" type="text" placeholder="{{ __('all-employee.search') }}"
                            class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 dark:bg-darkbg placeholder-gray-500 dark:text-white focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <a href="/tambah-jam-kerja-utama"
                        class="bg-primary hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                        <span>Tambah Jam Kerja</span>
                    </a>
                </div>
            </div>

            <!-- Right Side - Table -->
            <div class="dark:bg-darkbg rounded-lg shadow-sm p-6 border-1 dark:border-gray-600 border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Kelola Jam Kerja
                </h3>

                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                        <thead class="dark:bg-darkbg">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama Jam Kerja</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jam Masuk</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jam Pulang</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Dibuat Oleh</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal Dibuat</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Terakhir Diubah
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="dark:darkbg divide-y divide-gray-200 dark:divide-gray-600">
                            @foreach ($listJamKerja as $jamKerja)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                        {{ $jamKerja->nama_jam_kerja }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                        {{ $jamKerja->jam_masuk }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                        {{ $jamKerja->jam_pulang }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                        {{ $jamKerja->createdBy->nama }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                        {{ $jamKerja->created_at }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                        {{ $jamKerja->updated_at }}
                                    </td>
                                    <td class="px-2 py-4 whitespace-nowrap text-sm dark:text-white">
                                        <a href="{{ route('edit-jam-kerja', $jamKerja->id) }}"
                                            class="px-6 py-2 text-lg font-medium text-primary dark:hover:text-white hover:text-blue-800">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('hapus-jam-kerja-utama', $jamKerja->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus jam kerja ini?')"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-2 py-2 text-lg font-medium text-red-600 dark:hover:text-white hover:text-primary">
                                                <i class="fa-regular fa-trash-can text-md"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- <!-- Pagination -->
                <div
                    class="dark:bg-darkbg px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6 rounded-lg shadow-sm mt-4">
                    <div class="flex-1 flex justify-between sm:hidden">
                        @if ($jamKerjaData->onFirstPage())
                            <span
                                class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-400 bg-white cursor-not-allowed">{{ __('all-employee.previous') }}</span>
                        @else
                            <a href="{{ $jamKerjaData->previousPageUrl() }}"
                                class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">{{ __('all-employee.previous') }}</a>
                        @endif

                        @if ($jamKerjaData->hasMorePages())
                            <a href="{{ $jamKerjaData->nextPageUrl() }}"
                                class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">{{ __('all-employee.next') }}</a>
                        @else
                            <span
                                class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-400 bg-white cursor-not-allowed">{{ __('all-employee.next') }}</span>
                        @endif
                    </div>
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div class="flex items-center">
                            <p class="text-sm dark:text-white">{{ __('all-employee.showing') }}</p>
                            <form method="GET" action="{{ request()->url() }}" class="inline">
                                @foreach (request()->except(['perPage', 'page']) as $key => $value)
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endforeach 
                                <select name="perPage" onchange="this.form.submit()"
                                    class="mx-2 border border-gray-300 rounded-md text-sm dark:bg-darkbg dark:text-white focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                    <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10
                                    </option>
                                    <option value="25" {{ request('perPage') == 25 ? 'selected' : '' }}>25
                                    </option>
                                    <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50
                                    </option>
                                </select>
                            </form>
                            <p class="text-sm dark:text-white">
                                {{ __('all-employee.showing') }}
                                {{ $jamKerjaData->firstItem() }}
                                {{ __('all-employee.to') }}
                                {{ $jamKerjaData->lastItem() }}
                                {{ __('all-employee.of') }}
                                {{ $jamKerjaData->total() }}
                                {{ __('all-employee.records') }}
                            </p>
                        </div>
                        <div>
                            {{ $jamKerjaData->links('pagination::tailwind') }}
                        </div>
                    </div>
                </div> --}}


        </div>
    </div>
</div>
