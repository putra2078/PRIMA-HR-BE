<div class="min-h-screen dark:bg-darkbg">
    @section('title', 'Settings')
    {{-- Settings Container --}}
<div class="ml-68 mr-4 p-6 dark:bg-darkbg rounded-xl border-gray-300 border">
    {{-- Appearance Section --}}
    <div class="mb-8">
        <h3 class="text-lg font-semibold dark:text-white mb-1">{{ __('settings.appearance') }}</h3>
        <p class="text-sm text-gray-500 mb-4">{{ __('settings.customization') }}</p>
        
        <div class="flex justify-between items-center">
            <span class="dark:text-white">{{ __('settings.theme') }}</span>
            <div class="relative">
                <select 
                class="appearance-none bg-gray-50 border border-gray-200 rounded-md px-3 py-2 pr-8 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option>{{ __('settings.light') }}</option>
                    <option>{{ __('settings.dark') }}</option>
                    <option>{{ __('settings.system-default') }}</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

{{-- language section --}}
<div class="mb-8">
    <h3 class="text-lg font-semibold dark:text-white mb-1">{{ __('settings.language') }}</h3>
    <p class="text-sm text-gray-500 mb-4">{{ __('settings.select-language') }}</p>

    <div class="flex justify-between items-center">
        <span class="dark:text-white">{{ __('settings.language') }}</span>

        <div class="relative">
            <select
                wire:model="language"
                wire:change="setAppLocale($event.target.value)"
                class="appearance-none bg-gray-50 border border-gray-200 rounded-md px-3 py-2 pr-8 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
                <option value="en">English</option>
                <option value="id">Indonesian</option>
            </select>

            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
        </div>
    </div>
</div>



    {{-- Two-factor Authentication Section --}}
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <h3 class="text-lg font-semibold dark:text-white mb-1">{{ __('settings.two-factor-authentication') }}</h3>
                <p class="text-sm text-gray-500">{{ __('settings.keep-your-account-secure') }}</p>
            </div>
            <div class="ml-4">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" checked>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                </label>
            </div>
        </div>
    </div>

    {{-- Mobile Push Notifications Section --}}
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <h3 class="text-lg font-semibold dark:text-white mb-1">{{ __('settings.mobile-notification') }}</h3>
                <p class="text-sm text-gray-500">{{ __('settings.receive-push-notifications') }}</p>
            </div>
            <div class="ml-4">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" checked>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                </label>
            </div>
        </div>
    </div>

    {{-- Desktop Notification Section --}}
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <h3 class="text-lg font-semibold dark:text-white mb-1">{{ __('settings.desktop-notification') }}</h3>
                <p class="text-sm text-gray-500">{{ __('settings.receive-desktop-notifications') }}</p>
            </div>
            <div class="ml-4">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" checked>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                </label>
            </div>
        </div>
    </div>

    {{-- Email Notifications Section --}}
    <div class="mb-8">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <h3 class="text-lg font-semibold dark:text-white mb-1">{{ __('settings.email-notification') }}</h3>
                <p class="text-sm text-gray-500">{{ __('settings.receive-email-notifications') }}</p>
            </div>
            <div class="ml-4">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" checked>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                </label>
            </div>
        </div>
    </div>
</div>
</div>
