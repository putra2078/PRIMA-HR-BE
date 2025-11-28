<div class="p-5 bg-white dark:bg-darkbg rounded-xl shadow-md dark:shadow-lg shadow-gray-200 dark:shadow-gray-900/40 border border-gray-200 dark:border-gray-700 flex flex-col gap-5">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold dark:text-white">{{ __('dashboard.attendance-overview') }}</h3>
        <a href="#" class="text-purple-600 text-sm hover:underline">{{ __('dashboard.view-all') }}</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50 dark:bg-formdark">
                <tr class="text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300">
                    <th class="px-4 py-3 text-left">{{ __('dashboard.employee') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('dashboard.designation') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('dashboard.office') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('dashboard.check-in-time') }}</th>
                    </th>
                    <th class="px-4 py-3 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-darkbg divide-y divide-gray-200 dark:divide-gray-700">
                @if ($dataAttendance->isEmpty())
                    <tr>
                        <td colspan="9">
                            <div class="flex flex-col items-center justify-center py-10">
                                <i class="fa-solid fa-magnifying-glass text-gray-500 text-4xl py-8"></i>
                                <span class="text-gray-500 text-xl">Tidak ada data ditemukan</span>
                            </div>
                        </td>
                    </tr>
                @endif
                @foreach ($dataAttendance as $item)
                    
                        <tr class="border-b border-gray-200 dark:border-formdark h-14 text-gray-700 dark:text-white ">
                        <td class="py-3 px-4">
                            <div class="flex items-center space-x-3">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                                alt="Employee" class="w-8 h-8 rounded-full">
                                <span class="font-medium dark:text-white"></span>
                            </div>
                        </td>
                        <td class="py-3 px-4 dark:text-white">{{ $item->karyawan->nama_karyawan }}</td>
                        <td class="py-3 px-4 dark:text-white">Office</td>
                        <td class="py-3 px-4 dark:text-white">09:27 AM</td>
                        <td class="py-3 px-4">
                            <span
                            class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">On
                            Time</span>
                        </td>
                    </tr>
                @endforeach

                
            </tbody>
        </table>
    </div>
</div>