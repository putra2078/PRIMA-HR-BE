<div 
class="min-h-screen bg-white p-6 ml-64 rounded dark:bg-darkbg" 
x-data="{ showAdd: @entangle('showAdd'), showdelete: @entangle('showdelete'), }" 
x-cloak>
@section('title', 'Kelola Kantor')
    <div class="p-5 bg-white dark:bg-darkbg rounded-xl shadow-md dark:shadow-lg shadow-gray-200 dark:shadow-gray-900/40 border border-gray-200 dark:border-gray-700 flex flex-col gap-5">
        <h1 class="text-lg  text-gray-800 dark:text-white">Berikut ini adalah daftar Kantor</h1>

        <div class="flex justify-between items-center">
            {{-- search --}}
            <div class="flex gap-3 p-3 border-b border-gray-400 rounded-lg items-center">
                <i class="fa-solid fa-magnifying-glass text-xl dark:text-white"></i>
                <input 
                class="focus:outline-none dark:placeholder:text-grayColor dark:text-white" 
                type="text" 
                placeholder="Search"
                wire:model.live="search"
                >
            </div>
            {{-- add --}}
            <div class="flex gap-2">
                <button 
                x-on:click="showAdd = !showAdd"
                class="bg-primary text-white py-2 px-4 rounded-lg flex gap-2 items-center"  >
                    <i class="fa-solid fa-plus"></i>
                    Tambah Kantor
                </button>
            </div>
        </div>

        {{-- table --}}
        <table class="mt-2 min-w-full divide-y divide-gray-400 dark:divide-black-sedeng">
            <thead class="bg-gray-50 dark:bg-formdark ">
                <tr class="text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300">
                    <td class="px-4 py-3 text-left">No</td>
                    <td class="px-4 py-3 text-left">Nama</td>    
                    <td class="px-4 py-3 text-left">Alamat</td>
                    <td class="px-4 py-3 text-left">Latitude</td>
                    <td class="px-4 py-3 text-left">Longitude</td>
                    <td class="px-4 py-3 text-left">Radius Absen (m)</td>
                    <td class="px-4 py-3 text-left">Action</td>
                </tr>
            </thead>
            <tbody>
                @if ($office->isEmpty())
                    <tr>
                        <td colspan="7">
                            <div class="flex flex-col items-center justify-center py-10">
                                <i class="fa-solid fa-magnifying-glass text-gray-500 text-4xl py-8"></i>
                                <span class="text-gray-500 text-xl">Tidak ada data ditemukan</span>
                            </div>
                        </td>
                    </tr>
                @endif
                @foreach ($office as $item)
                <tr class="border-b border-gray-200 dark:border-formdark h-14 text-gray-700 dark:text-white">
                    <td  class="px-4 py-3">{{ $loop->iteration }}</td>
                    <td  class="px-4 py-3">{{ $item->nama }}</td>
                    <td  class="px-4 py-3">{{ $item->alamat }}</td>
                    <td  class="px-4 py-3">{{ $item->lat }}</td>
                    <td  class="px-4 py-3">{{ $item->long }}</td>
                    <td  class="px-4 py-3">{{ $item->radius_absen }} m</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-4">
                            <div class="cursor-pointer "
                                wire:click="setIdOffice({{$item->id}}, true)"   
                            >
                                <i class="fa-regular fa-pen-to-square text-lg text-primary"></i>
                            </div>
                            <div 
                                wire:click="setIdOffice({{$item->id}}, false)"
                                class="cursor-pointer "
                            >
                                <i class="fa-regular fa-trash-can text-lg text-red-600 hover:text-red-900"></i>
                            </div>                        
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $office->links() }}
    </div>

    {{-- modal tambah/edit Divisi --}}
   <div             
    class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center px-4"
    x-show="showAdd"
    @click.self="showAdd = false"
    >
    <div class="bg-white dark:bg-darkbg dark:text-white rounded-xl p-6 w-full max-w-md mx-auto shadow-lg space-y-6 transition-all">
        <h1 class="text-xl font-bold text-gray-800 dark:text-white">{{ $isEdit ? 'Edit' : 'Tambah' }} Kantor</h1>
        <hr class="border-gray-300 dark:border-grayColor">

        <form class="space-y-4" wire:submit.prevent="{{$isEdit ? 'update' : 'create'}}" >
            {{-- Nama --}}
            <div>
                <label class="block text-sm font-semibold mb-1">Nama *</label>
                <input type="text" wire:model="nama"
                    class="w-full border border-gray-300 dark:border-grayColor rounded-md focus:outline-none focus:ring-2 focus:ring-primary py-2 px-3 dark:placeholder:text-grayColor dark:bg-darkbg"
                    placeholder="cth: Kantor 1"
                >
                @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block text-sm font-semibold mb-1">Alamat *</label>
                <textarea wire:model="alamat"
                    class="w-full border border-gray-300 dark:border-grayColor rounded-md focus:outline-none focus:ring-2 focus:ring-primary py-2 px-3 dark:placeholder:text-grayColor dark:bg-darkbg"
                    placeholder="cth: Jl. Merdeka No. 123"
                ></textarea>
                @error('alamat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Latitude --}}
            <div>
                <label class="block text-sm font-semibold mb-1">Latitude *</label>
                <input type="text" wire:model="lat"
                    class="w-full border border-gray-300 dark:border-grayColor rounded-md focus:outline-none focus:ring-2 focus:ring-primary py-2 px-3 dark:placeholder:text-grayColor dark:bg-darkbg"
                    placeholder="-6.200000"
                >
                @error('lat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Longitude --}}
            <div>
                <label class="block text-sm font-semibold mb-1">Longitude *</label>
                <input type="text" wire:model="long"
                    class="w-full border border-gray-300 dark:border-grayColor rounded-md focus:outline-none focus:ring-2 focus:ring-primary py-2 px-3 dark:placeholder:text-grayColor dark:bg-darkbg"
                    placeholder="106.816666"
                >
                @error('long') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Radius Absen --}}
            <div>
                <label class="block text-sm font-semibold mb-1">Radius Absen (meter) *</label>
                <input type="number" wire:model="radius_absen"
                    class="w-full border border-gray-300 dark:border-grayColor rounded-md focus:outline-none focus:ring-2 focus:ring-primary py-2 px-3 dark:placeholder:text-grayColor dark:bg-darkbg"
                    placeholder="50"
                >
                @error('radius_absen') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Buttons --}}
            <div class="flex justify-end gap-2 pt-2">
                <button type="button"
                    class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 dark:text-white dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700"
                    x-on:click="showAdd = false" wire:click="resetForm">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-primary text-white rounded-md hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<div x-show="showdelete" 
     class="fixed inset-0 bg-black/50 z-50 flex justify-center items-center px-4">
    <div class="relative bg-white dark:bg-gray-700 rounded-lg shadow-lg w-full max-w-md">
        <button x-on:click="showdelete = false" 
            class="absolute top-3 right-3 text-gray-400 hover:text-gray-900 dark:hover:text-white">
            ✕
        </button>
        <div class="px-6 py-8 text-center">
            <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200"
                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
            </svg>
            <h3 class="mb-5 text-lg font-medium text-gray-700 dark:text-gray-300">
                Apakah anda yakin ingin menghapus data ini?
            </h3>
            <button 
                wire:click="delete"
                type="button" 
                class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-lg">
                Ya, Hapus
            </button>
            <button 
                type="button" 
                x-on:click="showdelete = false"
                class="ml-3 px-5 py-2.5 rounded-lg border text-gray-700 dark:text-gray-300">
                Batal
            </button>
        </div>
    </div>
</div>

</div>
