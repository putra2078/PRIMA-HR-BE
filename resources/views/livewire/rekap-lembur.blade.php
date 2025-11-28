<div x-cloak class="dark:bg-darkbg bg-white shadow-md p-6 ml-64 min-h-screen" x-data="{ showFilter: @entangle('showFilter') }">
    @section('title', 'Rekap Lembur Bulanan')

    <div class="text-center mb-6">
        <h2 class="text-xl font-semibold dark:text-white">Laporan Lembur Bulanan</h2>
        <p class="text-sm text-gray-600 dark:text-white">CV. Teknologi Adhikarya Prima</p>
    </div>

    <div class="mb-4">
        <span class="font-semibold dark:text-white">
            Periode: {{ $rentang_waktu }}
        </span>
    </div>

    <!-- FILTER FORM -->
    
    <div class="flex justify-start items-center mb-5">
            <div class="flex gap-2">
                {{-- search --}}
                <div class="flex  gap-2 p-2 shadow-sm dark:shadow-gray-700 rounded-md">
                    <i class="fa-solid fa-magnifying-glass text-xl dark:text-white "></i>
                    <input 
                    wire:model.live="search"
                    type="text" 
                    class="focus:outline-none dark:placeholder:text-grayColor dark:text-white" placeholder="{{ __('attendance.search') }}">
                </div>
                {{-- filter --}}
                <button wire:click="$set('showFilter', true)"
                    class="inline-flex items-center px-4 py-2 bg-primary rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary/50 focus:outline-none transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter
                </button>
                <button 
                    type="button"
                    wire:click="exportExcel"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded inline-flex items-center">
                    <i class="fa-solid fa-file-excel mr-2"></i>
                    Export Excel
                </button>
            </div>
        </div>

{{-- <div class="mb-4 flex justify-end">
    <button 
        type="button"
        wire:click="exportExcel"
        class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded inline-flex items-center">
        <i class="fa-solid fa-file-excel mr-2"></i>
        Export Excel
    </button>
</div> --}}

<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="dark:bg-darkbg bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIP</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Masuk</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam Selesai</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durasi</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Uraian Tugas</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse ($dataLembur as $index => $data)
                <tr class="hover:bg-gray-50 dark:hover:bg-blue-950">
                    <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white text-center">
                        {{ $dataLembur->firstItem() + $index }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                        {{ $data->karyawan?->nip ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                        {{ $data->karyawan?->nama_karyawan ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                        {{ $data->tanggal }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                        {{ $data->jam_masuk }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                        {{ $data->jam_keluar }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                        {{ $data->durasi }} Jam
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm dark:text-white">
                        {{ $data->keterangan }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-10">
                        <i class="fa-solid fa-magnifying-glass text-gray-500 text-3xl mb-3"></i>
                        <div class="text-gray-500 text-lg">Tidak ada data lembur</div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- PAGINATION -->
<div class="mt-4">
    {{ $dataLembur->onEachSide(1)->links() }}
</div>

<!-- Modal filter -->
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" x-show="showFilter">
    <div class="bg-white dark:bg-modaldark rounded-2xl shadow-lg w-full max-w-lg p-6 relative">

        {{-- close --}}
        <button class="absolute top-3 right-3 text-gray-500 hover:text-red-500" x-on:click="showFilter = false">
        ✕
        </button>

        <h2 class="text-xl font-semibold mb-5 text-gray-800 dark:text-white">Filter Data Karyawan</h2>

        <form class="flex flex-col gap-5" wire:submit.prevent="filterSubmit">
        {{-- karyawan --}}
        <div x-data="{ open: false, search: '', selectAll: false }" class="relative">
            <label class="block text-sm font-medium text-gray-700 mb-1 dark:text-white">
                Karyawan
            </label>
            {{-- open dropdown --}}
            <button 
                type="button" 
                @click="open = !open"
                class="w-full flex justify-between items-center border border-gray-300 dark:border-gray-600 rounded-md py-2 px-3 bg-white dark:bg-formdark text-sm text-black dark:text-white"
            >
                Pilih Karyawan
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Dropdown -->
            <div 
                x-show="open" 
                @click.away="open = false"
                class="absolute z-50 mt-1 w-full text-sm border border-gray-300 dark:border-gray-600 rounded-md py-2 px-1 bg-white text-black focus:outline-none dark:bg-formdark dark:text-white  shadow-lg max-h-72"
            >
                <!-- Search box -->
                <div class="p-2 border-b border-gray-200 dark:border-gray-600">
                    <input 
                        type="text" 
                        placeholder="Cari karyawan..." 
                        x-model="search"
                        class="w-full px-2 py-1 focus:outline-none text-sm border-gray-300 rounded dark:bg-gray-600 dark:text-white"
                    >
                </div>

                <!-- Select All -->
                <label class="flex items-center px-3 py-2 text-sm font-semibold cursor-pointer bg-gray-50 dark:bg-gray-700">
                    <input 
                        type="checkbox" 
                        x-model="selectAll"
                        @change="
                            if(selectAll){
                                @this.set('karyawan_id', {{ $dataKaryawan->pluck('id') }});
                            }else{
                                @this.set('karyawan_id', []);
                            }
                        "
                        class="mr-2"  
                    >
                    Pilih Semua
                </label>

                <!-- List -->
                <div class="max-h-60 overflow-y-auto">
                    @foreach($dataKaryawan as $item)
                        <template x-if="{{ json_encode(strtolower($item->nama_karyawan)) }}.includes(search.toLowerCase())">
                            <label class="flex items-center px-3 py-2 text-sm cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-700">
                                <input 
                                    type="checkbox" 
                                    value="{{ $item->id }}" 
                                    wire:model="karyawan_id"
                                    class="mr-2"
                                >
                                {{ $item->nama_karyawan }}
                            </label>
                        </template>
                    @endforeach
                </div>
            </div>
        </div>

    
        
        
        {{-- filter --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1 dark:text-white">Rentang Waktu</label>
            <select wire:model.live="filter_temp.rentang_waktu" class="bg-gray-50 dark:bg-formdark border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5  dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                <option value="hari_ini" >Hari Ini (default)</option>
                <option value="kemarin">Kemarin</option>
                <option value="7">7 Hari yang lalu</option>
                <option value="bulan_ini">Bulan Ini</option>
                <option value="bulan_lalu">Bulan Lalu</option>
                <option value="tahun_ini">Tahun Ini</option>
                <option value="rentang">Rentang Tanggal</option>
            </select>
        </div>
        
        @if ($filter_temp['rentang_waktu'] == 'rentang')
        <!-- Tanggal Dari & Sampai -->
        <div class=" grid grid-cols-2 gap-4">
            <div>
            <label for="dari" class="block text-sm font-medium text-gray-700 mb-1 dark:text-white">Dari Tanggal *</label>
            <input type="date" wire:model="fromDate" class="text-sm w-full rounded-lg dark:bg-formdark py-2 px-3 dark:text-white shadow-sm shadow-primaryShadow focus:outline-none">
            </div>
            <div>
            <label for="sampai" class="block text-sm font-medium text-gray-700 mb-1 dark:text-white">Sampai Tanggal *</label>
            <input type="date" wire:model="toDate" class="text-sm w-full rounded-lg dark:bg-formdark py-2 px-3 dark:text-white shadow-sm shadow-primaryShadow focus:outline-none">
            </div>
        </div>
        @endif


        <!-- Tombol Aksi -->
        <div class="flex justify-end space-x-3">
            <button type="reset"
            class="px-6 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 dark:hover:text-primary dark:text-white">
            Reset
            </button>
            <button type="submit" class="px-6 py-2 rounded-lg bg-primary text-white hover:bg-blue-700">
            Terapkan
            </button>
        </div>
        </form>
    </div>
    </div>
{{-- Modal filter close --}}

</div>
