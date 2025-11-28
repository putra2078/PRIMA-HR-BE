<div 
class="min-h-screen bg-white p-6 ml-64 rounded dark:bg-darkbg" 
x-data="{ showAdd: @entangle('showAdd'), showdelete: @entangle('showdelete'), }" 
x-cloak>
@section('title', 'Kelola Jabatan')
    <div class="p-5 bg-white dark:bg-darkbg rounded-xl shadow-md dark:shadow-lg shadow-gray-200 dark:shadow-gray-900/40 border border-gray-200 dark:border-gray-700 flex flex-col gap-5">
        <h1 class="text-lg  text-gray-800 dark:text-white">Berikut ini adalah daftar Divisi</h1>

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
                wire:click=""
                class="bg-primary text-white py-2 px-4 rounded-lg flex gap-2 items-center"  >
                    <i class="fa-solid fa-plus"></i>
                    Tambah Jabatan
                </button>
            </div>
        </div>
         {{-- table --}}
        <table class="mt-2 min-w-full divide-y divide-gray-400 dark:divide-black-sedeng">
            <thead class="bg-gray-50 dark:bg-formdark ">
                <tr class="text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300">
                    <td class="px-4 py-3 text-left">No</td>
                    <td class="px-4 py-3 text-left">Nama Jabatan</td>    
                    <td class="px-4 py-3 text-left">Di buat oleh</td>
                    <td class="px-4 py-3 text-left">Status</td>
                    <td class="px-4 py-3 text-left">Action</td>
                </tr>
            </thead>
            <tbody>
                @if ($dataDivisi->isEmpty())
                    <tr>
                        <td colspan="7">
                            <div class="flex flex-col items-center justify-center py-10">
                                <i class="fa-solid fa-magnifying-glass text-gray-500 text-4xl py-8"></i>
                                <span class="text-gray-500 text-xl">Tidak ada data ditemukan</span>
                            </div>
                        </td>
                    </tr>
                @endif
                @foreach ($dataDivisi as $item)
                    
                <tr class="border-b border-gray-200 dark:border-formdark h-14 text-gray-700 dark:text-white"">
                    <td  class="px-4 py-3">{{ $loop->iteration}}</td>
                    <td  class="px-4 py-3">{{ $item->nama_divisi }}</td>
                    <td  class="px-4 py-3">{{ $item->admin->nama }}</td>
                    <td  class="px-4 py-3">
                        {{ $item->status == 1 ? 'Aktif' : 'Tidak Aktif' }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-4">
                            <div class="cursor-pointer "
                                wire:click="setIdDivisi({{$item->id}}, {{ true }})"   
                            >

                                <i class="fa-regular fa-pen-to-square text-lg text-primary"></i>
                                
                            </div>
                            <div 
                                wire:click="setIdDivisi({{$item->id}}, {{ false }})"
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
        {{ $dataDivisi->links() }}
    </div>

    {{-- modal tambah/edit Divisi --}}
   <div             
    class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center px-4"
    x-show="showAdd"
    {{-- self untuk meng close modal di luar area --}}
    @click.self="showAdd = false"
    >
    <div class="bg-white dark:bg-darkbg dark:text-white rounded-xl p-6 w-full max-w-md mx-auto shadow-lg space-y-6 transition-all">
        <h1 class="text-xl font-bold text-gray-800 dark:text-white">{{ $isEdit ? 'Edit' : 'Tambah' }} Jabatan</h1>
        <hr class="border-gray-300 dark:border-grayColor">

        <form class="space-y-4" wire:submit.prevent="{{$isEdit ? 'update' : 'create'}}" >
            {{-- Nama Jabatan --}}
            <div>
                <label class="block text-sm font-semibold mb-1">Nama Divisi *</label>
                <input type="text" wire:model="nama_divisi"
                    class="w-full border border-gray-300 dark:border-grayColor rounded-md focus:outline-none focus:ring-2 focus:ring-primary py-2 px-3 dark:placeholder:text-grayColor dark:bg-darkbg"
                    placeholder="cth: Web Developer"
                >
                @error('nama_divisi')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Slug --}}
            <div>
                <label class="block text-sm font-semibold mb-1">Slug *</label>
                <input type="text" wire:model="slug"
                    class="w-full border border-gray-300 dark:border-grayColor rounded-md focus:outline-none focus:ring-2 focus:ring-primary py-2 px-3 dark:placeholder:text-grayColor dark:bg-darkbg"
                    placeholder="cth: web-developer"
                >
                @error('slug')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status --}}
            <div>
                <label class="block text-sm font-semibold mb-1">Status</label>
                <select wire:model="status"
                    class="w-full border border-gray-300 dark:border-grayColor rounded-md py-2 px-3 bg-white text-black focus:outline-none dark:bg-darkbg dark:text-white">
                    <option value="">Pilih Status</option>
                    <option value="1">Aktif</option>
                    <option value="0">Tidak Aktif</option>
                </select>
                @error('status')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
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

    {{-- modal delete --}}
<div x-show="showdelete" tabindex="-1" x-bind:class="showdelete ? 'flex' : 'hidden'" class="overflow-y-auto overflow-x-hidden fixed  z-50 justify-center items-center w-full md:inset-0 max-h-full bg-black/50">
    <div class="relative h-w-full max-w-md max-h-full ">
        <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
            <button x-on:click="showdelete = !showdelete" type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="popup-modal">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
                <span class="sr-only" >Close modal</span>
            </button>
            <div class="px-4 py-8  text-center">
                <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Apakah anda yakin ingin menghapus data ini?</h3>
                <button 
                wire:click="delete"
                type="button" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center">
                    Ya, Saya Yakin!
                </button>
                <button data-modal-hide="popup-modal" type="button" class="py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700" x-on:click="showdelete = !showdelete">Tidak, Batalkan</button>
            </div>
        </div>
    </div>
</div>

    
</div>  