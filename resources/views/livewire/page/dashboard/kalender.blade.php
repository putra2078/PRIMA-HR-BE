<div class="p-5 bg-white dark:bg-darkbg rounded-xl shadow-md dark:shadow-lg shadow-gray-200 dark:shadow-gray-900/40 border border-gray-200 dark:border-gray-700 flex flex-col gap-5 ">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold dark:text-white">{{ __('dashboard.my-schedule') }}</h3>
        <div class="flex gap-2">
            <button wire:click="previousMonth" class="px-2 py-1 bg-gray-200 rounded">‹</button>
            <button wire:click="nextMonth" class="px-2 py-1 bg-gray-200 rounded">›</button>
        </div>
    </div>

    <div class="text-center mb-4">
        <h4 class="text-lg font-semibold dark:text-white">
            {{ \Carbon\Carbon::create($currentYear, $currentMonth)->translatedFormat('F Y') }}
        </h4>
    </div>

    <div class="grid grid-cols-7 gap-1 mb-4">
        @foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day)
            <div class="text-center text-xs font-medium text-gray-500 py-2 dark:text-white">{{ $day }}</div>
        @endforeach

        {{-- Empty cells before start of month --}}
        @for ($i = 0; $i < $startOfMonth; $i++)
            <div></div>
        @endfor

        {{-- Days --}}
        @for ($day = 1; $day <= $daysInMonth; $day++)
            @php
                $date = \Carbon\Carbon::create($currentYear, $currentMonth, $day);
            @endphp
            <div class="text-center py-2 text-sm cursor-pointer rounded
            {{ 
                $date->isToday() 
                ? 'bg-purple-600 text-white font-bold'
                : 'text-gray-600 dark:text-white hover:bg-gray-100 dark:hover:text-darkbg'
            }}">
                {{ $day }}
            </div>
        @endfor
    </div>
</div>
