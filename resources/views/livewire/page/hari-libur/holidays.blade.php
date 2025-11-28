<div 
    class="min-h-screen bg-white p-6 ml-64 rounded dark:bg-darkbg" 
    x-data="{ 
    showAdd:  @entangle('showAdd'), 
    showdelete:@entangle('showdelete'), 
    id_hari:@entangle('id_hari'), 
    
    }" 
    x-cloak
    >
    @section('title', 'Hari Libur')
    <div class="p-5 bg-white dark:bg-darkbg rounded-xl shadow-md dark:shadow-lg shadow-gray-200 dark:shadow-gray-900/40 border border-gray-200 dark:border-gray-700 flex flex-col gap-5">
        <h1 class="text-lg  text-gray-800 dark:text-white">Berikut ini adalah daftar Hari Libur</h1>
        <div class="flex justify-between items-center">
            {{-- search --}}
            <div class="flex gap-2 p-2 shadow-sm rounded-md cursor-pointer">
                <i class="fa-solid fa-magnifying-glass text-2xl dark:text-white"></i>
                <input 
                type="text" 
                wire:model.live="search"
                class="focus:outline-none dark:placeholder:text-grayColor dark:text-white"
                placeholder="{{ __('holidays.search') }}"
                >
            </div>
            {{-- add --}}
            <div>
                <button class="cursor-pointer bg-primary text-white py-2 px-4 rounded-lg flex gap-2 items-center" type="submit"
                    x-on:click="showAdd = true"
                    <i class="fa-solid fa-plus"></i>
                    {{ __('holidays.add_holiday') }}
                </button>
            </div>
        </div>
        {{-- table --}}
        <table class="mt-2 min-w-full divide-y divide-gray-400 dark:divide-black-sedeng">
            <thead class="bg-gray-50 dark:bg-formdark">
                <tr class="text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 ">
                    <td class="px-4 py-3 text-left">{{ __('holidays.holiday_date') }}</td>
                    <td class="px-4 py-3 text-left">{{ __('holidays.holiday_day') }}</td>
                    <td class="px-4 py-3 text-left">{{ __('holidays.holiday_name') }}</td>
                    <td class="px-4 py-3 text-left">{{ __('all-employee.action') }}</td>
                    
                </tr>
            </thead>
            <tbody>
                @if ($dataholiday->isEmpty())
                    <tr>
                        <td colspan="7">
                            <div class="flex flex-col items-center justify-center py-10">
                                <i class="fa-solid fa-magnifying-glass text-gray-500 text-4xl py-8"></i>
                                <span class="text-gray-500 text-xl">Tidak ada data ditemukan</span>
                            </div>
                        </td>
                    </tr>
                @endif
                @foreach ($dataholiday as $item)
                <tr class="border-b border-gray-200 dark:border-formdark h-14 text-gray-700 dark:text-white ">
                    <td  class="py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-1 h-9 {{ $item->isPast ? 'bg-grayColor' : 'bg-primary' }}">
                            </div>
                            <p>
                                {{ $item->tanggal_format }}
                            </p>
                        </div>
                    </td>
                    <td class="px-4 py-3">{{ $item->hari }}</td>
                    <td class="px-4 py-3">{{ $item->keterangan }}</td>
                    <td class="px-4 py-3">
                    <div class="flex items-center gap-4">
                            <div
                            class="cursor-pointer"
                            
                            wire:click="setEdit({{$item->id}})"
                            >

                                <i class="fa-regular fa-pen-to-square text-lg text-primary"></i>
                                
                            </div>
                            <div 
                            class="cursor-pointer"
                            wire:click="setIdHari({{$item->id}})"
                            >
                                <i class="fa-regular fa-trash-can text-lg text-red-600 hover:text-red-900"></i>
                            </div>   
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $dataholiday->links() }}

        <div class="flex gap-2 dark:text-white">
            <div class="flex items-center gap-2">
                <div class="h-2 w-2 bg-primary rounded-full"></div>
                <h1 class="font-bold text-sm " >Mendatang</h1>
            </div>
            <div class="flex items-center gap-2">
                <div class="h-2 w-2 bg-grayColor rounded-full"></div>
                <h1 class="font-bold text-sm">Berlalu</h1>
            </div>

        </div>
    </div>

    {{-- modal add --}}
    <div class="fixed inset-0 bg-black/50 z-50 flex items-center" x-show="showAdd">
        <div
        class="bg-white  dark:bg-darkbg dark:text-white rounded-md p-4 sm:p-6 w-[90%] max-w-md mx-auto shadow-lg space-y-5 ">
            <h1 class="font-bold text-lg">{{ $isEdit ? 'Edit' : 'New' }} Holiday</h1>
            <hr class="dark:border-grayColor">

            <form class="flex flex-col gap-3" wire:submit.prevent="{{ $isEdit ? 'edit' : 'create' }}">
                <input 
                    type="text"
                    class="w-full border border-grayColor rounded-md focus:outline-none py-2 px-3 dark:placeholder:text-grayColor"
                    placeholder="Holiday Name"
                    wire:model="keterangan"
                    >
                @error('keterangan')
                    <h1 class="text-red-500">{{ $message }}</h1>
                @enderror
                <input 
                    type="date"
                    class="w-full border border-grayColor rounded-md focus:outline-none py-2 px-3 dark:placeholder:text-grayColor"
                    placeholder="Select Date"
                    wire:model="tanggal"
                    >
                @error('tanggal')
                    <h1 class="text-red-500">{{ $message }}</h1>
                @enderror
                    <div class="flex gap-2 cursor-pointer">
                        <a
                            class="cursor-pointer w-full border border-grayColor py-2 px-3 rounded-md text-center dark:bg-darkbg dark:text-white"
                            x-on:click="showAdd = !showAdd">
                            Cancel
                        </a>
                        <button class="cursor-pointer w-full bg-primary text-white py-2 px-3 rounded-md text-center" type="submit">
                            Save
                        </button>
                    </div>
            </form>

        </div>
    </div>

    {{-- modal delete --}}
    <div x-show="showdelete" tabindex="-1" x-bind:class="showdelete ? 'flex' : 'hidden'" class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                <button x-on:click="showdelete = !showdelete" type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="popup-modal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only" >Close modal</span>
                </button>
                <div class="p-4 md:p-5 text-center">
                    <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Are you sure you want to delete this product?</h3>
                    <button 
                    wire:click="delete"
                    type="button" 
                    class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center"
                    >
                        Yes, I'm sure 
                    </button>
                    <button data-modal-hide="popup-modal" type="button" class="py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700" x-on:click="showdelete = !showdelete">No, cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>