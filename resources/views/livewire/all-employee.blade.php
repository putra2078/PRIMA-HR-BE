<div>
    @section('title', 'Data Karyawan')
    <div class="min-h-screen dark:bg-darkbg ml-64 p-6">
        <div class="w-full mx-auto">
            <!-- Header Section -->
            <div class="dark:bg-darkbg rounded-lg shadow-sm p-6 mb-6">
                <div class="flex justify-between items-center mb-6">
                    <!-- Search Bar -->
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

                    <!-- Action Buttons -->
                    <div class="flex space-x-3 ml-4">
                        <a href="{{ route('add-employee') }}"
                            class="btn inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            {{ __('all-employee.add-new-employee') }}
                        </a>
                        <button wire:click="$set('showModal', true)"
                            class="inline-flex items-center px-4 py-2 dark:bg-darkbg border dark:border-gray-400 rounded-md font-semibold text-xs dark:text-white uppercase tracking-widest hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            Filter
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="dark:bg-darkbg">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    {{ __('all-employee.employee-name') }}</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    NIP</th>
                                {{-- <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    {{ __('all-employee.department') }}</th> --}}
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    {{ __('all-employee.designation') }}</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nomor WA</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Alamat
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    {{ __('all-employee.action') }}</th>
                            </tr>
                        </thead>
                        <tbody class="dark:darkbg divide-y divide-gray-200">

                            @if ($allKaryawan->isEmpty())
                                <tr>
                                    <td colspan="7">
                                        <div class="flex flex-col items-center justify-center py-10">
                                            <i class="fa-solid fa-magnifying-glass text-gray-500 text-4xl py-8"></i>
                                            <span class="text-gray-500 text-xl">Tidak ada data karyawan</span>
                                        </div>
                                    </td>
                                </tr>
                            @else
                                @foreach ($allKaryawan as $employee)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-blue-950">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <img class="h-10 w-10 rounded-full object-cover"
                                                        src="{{ $employee->foto }}">
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium dark:text-white">
                                                        {{ $employee->nama_karyawan }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                            {{ $employee->nip }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                            {{ $employee->jabatan['nama_jabatan'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                            {{ $employee->no_hp }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                                            {{ $employee->alamat }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                                {{ $employee->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <a href="detail-karyawan/{{ $employee->id }}"
                                                    class="btn text-indigo-600 hover:text-indigo-900">
                                                    <i class="fa-regular fa-eye text-lg"></i>
                                                </a>
                                                <a href="edit_karyawan/{{ $employee->id }}"
                                                    class="btn text-indigo-600 hover:text-indigo-900">
                                                    <i class="fa-regular fa-pen-to-square text-lg"></i>
                                                </a>
                                                <button wire:click="confirmDelete({{ $employee->id }})" type="button"
                                                    class="btn text-red-600 hover:text-red-900">
                                                    <i class="fa-regular fa-trash-can text-lg"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>

                    <!-- Modal Delete -->
                    @if ($showDeleteModal)
                        <div class="fixed inset-0 z-50 flex items-center justify-center">
                            <!-- Background -->
                            <div class="absolute inset-0 bg-black/50" wire:click="$set('showDeleteModal', false)"></div>

                            <!-- Modal Content -->
                            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 z-50">
                                <div class="text-center">
                                    <svg class="mx-auto mb-4 text-gray-400 w-12 h-12" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <h2 class="text-lg font-bold mb-4">Konfirmasi Hapus</h2>
                                    <p class="mb-6 text-gray-600">Apakah kamu yakin ingin menghapus data karyawan ini?
                                    </p>

                                    <div class="flex justify-center gap-4">
                                        <button wire:click="$set('showDeleteModal', false)"
                                            class="px-4 py-2 border rounded-md text-gray-600 hover:bg-gray-100">Batal</button>
                                        <button wire:click="delete"
                                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Ya,
                                            Hapus</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

            <!-- Pagination -->
            <div
                class="dark:bg-darkbg px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6 rounded-lg shadow-sm">
                <div class="flex-1 flex justify-between sm:hidden">
                    @if ($allKaryawan->onFirstPage())
                        <span
                            class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-400 bg-white cursor-not-allowed">{{ __('all-employee.previous') }}</span>
                    @else
                        <button wire:click="previousPage"
                            class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">{{ __('all-employee.previous') }}</button>
                    @endif

                    @if ($allKaryawan->hasMorePages())
                        <button wire:click="nextPage"
                            class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">{{ __('all-employee.next') }}</button>
                    @else
                        <span
                            class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-400 bg-white cursor-not-allowed">{{ __('all-employee.next') }}</span>
                    @endif
                </div>
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div class="flex items-center">
                        <p class="text-sm dark:text-white">{{ __('all-employee.showing') }}</p>
                        <select wire:model.live="perPage"
                            class="mx-2 border border-gray-300 rounded-md text-sm dark:bg-darkbg dark:text-white focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                        <p class="text-sm dark:text-white">
                            {{ __('all-employee.showing') }}
                            {{ $allKaryawan->firstItem() }}
                            {{ __('all-employee.to') }}
                            {{ $allKaryawan->lastItem() }}
                            {{ __('all-employee.of') }}
                            {{ $allKaryawan->total() }}
                            {{ __('all-employee.records') }}
                        </p>
                    </div>
                    <div>
                        {{ $allKaryawan->links('pagination::tailwind') }}
                    </div>
                </div>
            </div>

            <!-- Modal Overlay -->
            <div wire:show="showModal" class="fixed inset-0 z-40 flex items-center justify-center">
                <!-- Blur Background -->
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
                <!-- Modal Container -->
                <div class="fixed inset-0 flex items-center justify-center z-50" wire:click.self="cancel">
                    <div class="bg-white rounded-xl p-6 w-full max-w-md shadow-lg space-y-4">
                        <h2 class="text-lg font-bold">Filter</h2>

                        <!-- Search -->
                        <input type="text" placeholder="{{ __('all-employee.search-employee') }}"
                            class="w-full px-3 py-2 border rounded-md focus:outline-none">

                        <!-- Department -->
                        <div>
                            <p class="text-sm font-semibold mb-2">{{ __('all-employee.department') }}</p>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach ($departments as $dept)
                                    <label class="flex items-center space-x-2">
                                        <input type="checkbox" wire:model="selectedDepartments"
                                            value="{{ $dept }}"
                                            class="form-checkbox text-primary focus:ring-primary">
                                        <span>{{ $dept }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Select Type -->
                        <div>
                            <p class="text-sm font-semibold mb-2">{{ __('all-employee.select-type') }}</p>
                            <div class="flex space-x-4">
                                <label class="flex items-center space-x-2">
                                    <input type="radio" wire:model="type" value="Office"
                                        class="form-radio text-primary focus:ring-primary">
                                    <span>{{ __('all-employee.office') }}</span>
                                </label>
                                <label class="flex items-center space-x-2">
                                    <input type="radio" wire:model="type" value="Work from Home"
                                        class="form-radio text-primary focus:ring-primary">
                                    <span>{{ __('all-employee.work-from-home') }}</span>
                                </label>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-end space-x-2 pt-2">
                            <button wire:click="cancel"
                                class="px-4 py-2 border rounded-md text-gray-600 hover:bg-gray-100">{{ __('all-employee.cancel') }}</button>
                            <button wire:click="applyFilter"
                                class="px-4 py-2 bg-primary text-white rounded-md">{{ __('all-employee.apply') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
