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
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 border-1 dark:border-white border-gray-200 rounded-lg">
                <!-- Left Side - Form -->
                <div class="dark:bg-darkbg rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Form Input Jam kerja</h3>

                    <!-- Livewire Form -->
                    <form wire:submit.prevent="inputJamKerja" class="space-y-6">
                        
                        <!-- Shift Selection -->
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label for="shift_karyawan" class="block text-sm font-medium text-gray-700 dark:text-white">
                                    Pilih Jam Kerja Atau Shift
                                </label>
                                <select wire:model="shift_karyawan" id="shift_karyawan"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm dark:bg-darkbg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:text-white">
                                    <option value="">Pilih Jam Kerja</option>
                                    @foreach ($listJamKerja as $shift)
                                        <option value="{{ $shift->id }}">
                                            {{ $shift->nama_jam_kerja }}
                                            ({{ substr($shift->jam_masuk, 0, -3) }} -
                                            {{ substr($shift->jam_pulang, 0, -3) }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('shift_karyawan')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Date Range -->
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label for="dari_tanggal" class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    Dari Tanggal
                                </label>
                                <div class="relative">
                                    <input type="date" wire:model="dari_tanggal" id="dari_tanggal"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-darkbg dark:text-white">
                                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                        <i class="fa-regular fa-calendar dark:text-gray-400"></i>
                                    </div>
                                </div>
                                @error('dari_tanggal')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="sampai_tanggal" class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                    Sampai Tanggal
                                </label>
                                <div class="relative">
                                    <input type="date" wire:model="sampai_tanggal" id="sampai_tanggal"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-darkbg dark:text-white">
                                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                        <i class="fa-regular fa-calendar dark:text-gray-400"></i>
                                    </div>
                                </div>
                                @error('sampai_tanggal')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-end space-x-4 pt-6">
                            <a href="/detail-karyawan/{{ $karyawan->id }}"
                                class="px-6 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium dark:text-white dark:bg-darkbg hover:bg-gray-50 dark:hover:bg-blue-950 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                {{ __('add-employee.cancel') ?? 'Cancel' }}
                            </a>
                            <button type="submit"
                                class="px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Tambahkan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Right Side - Table -->
                <div class="dark:bg-darkbg rounded-lg shadow-sm p-6 border-1 dark:border-white border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">{{ $karyawan->nama_karyawan }}</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="dark:bg-darkbg">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        No</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Shift</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jam Masuk</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jam Pulang</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('all-employee.action') ?? 'Action' }}</th>
                                </tr>
                            </thead>

                            <tbody class="dark:darkbg divide-y divide-gray-200">
                                @forelse ($jamKerjaData as $jamKerja)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                            {{ ($jamKerjaData->currentPage() - 1) * $jamKerjaData->perPage() + $loop->iteration }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                            {{ \Carbon\Carbon::parse($jamKerja->tanggal)->format('d/m/Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                            {{ $jamKerja->nama_jam_kerja }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                            {{ substr($jamKerja->jam_masuk, 0, -3) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                            {{ substr($jamKerja->jam_pulang, 0, -3) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                            <button wire:click="deleteJamKerja({{ $jamKerja->id }})"
                                                    wire:confirm="Yakin ingin menghapus jam kerja ini?"
                                                    class="px-6 mx-1 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-800 hover:bg-red-900 focus:outline-none focus:ring-0.5 focus:ring-offset-2">
                                                <i class="fa-regular fa-trash-can text-md"></i>
                                            </button>

                                            <a href="{{ route('edit-jam-kerja-karyawan', $jamKerja->id) }}"
                                                class="px-6 mx-1 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-yellow-500 hover:bg-yellow-600 focus:outline-none focus:ring-0.5 focus:ring-offset-2">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-sm dark:text-white">
                                            Belum ada data jam kerja
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $jamKerjaData->links() }}
                    </div>
                </div>
            </div>

            <!-- Pagination Controls -->
            <div class="dark:bg-darkbg px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6 rounded-lg shadow-sm mt-4">
                <div class="flex-1 flex justify-between sm:hidden">
                    @if ($jamKerjaData->onFirstPage())
                        <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-400 bg-white cursor-not-allowed">
                            {{ __('all-employee.previous') ?? 'Previous' }}
                        </span>
                    @else
                        <button wire:click="previousPage" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            {{ __('all-employee.previous') ?? 'Previous' }}
                        </button>
                    @endif

                    @if ($jamKerjaData->hasMorePages())
                        <button wire:click="nextPage" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            {{ __('all-employee.next') ?? 'Next' }}
                        </button>
                    @else
                        <span class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-400 bg-white cursor-not-allowed">
                            {{ __('all-employee.next') ?? 'Next' }}
                        </span>
                    @endif
                </div>
                
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div class="flex items-center">
                        <p class="text-sm dark:text-white">{{ __('all-employee.showing') ?? 'Showing' }}</p>
                        <select wire:model.live="perPage" class="mx-2 border border-gray-300 rounded-md text-sm dark:bg-darkbg dark:text-white focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                        <p class="text-sm dark:text-white">
                            {{ __('all-employee.showing') ?? 'Showing' }}
                            {{ $jamKerjaData->firstItem() }}
                            {{ __('all-employee.to') ?? 'to' }}
                            {{ $jamKerjaData->lastItem() }}
                            {{ __('all-employee.of') ?? 'of' }}
                            {{ $jamKerjaData->total() }}
                            {{ __('all-employee.records') ?? 'records' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>