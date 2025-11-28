<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: false }" x-bind:class="darkMode ? 'dark' : ''">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/notyf.js'])
    {{-- load assets --}}
    <link rel="stylesheet" href="{{ secure_asset('build/assets/app-KO2PqGO3.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('build/assets/app-l0sNRNKZ.js') }}">
    {{-- icon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'dark-bg': '#1a1a1a',
                        'dark-card': '#2a2a2a',
                        'dark-border': '#374151',
                    }
                }
            }
        }
    </script>
    <style>
        .status-hadir {
            background-color: #10b981;
        }

        .status-izin {
            background-color: #f59e0b;
        }

        .status-alpha {
            background-color: #ef4444;
        }

        .status-libur {
            background-color: #3b82f6;
        }

        .status-weekend {
            background-color: #6b7280;
        }

        .bg-gray-650 {
            background-color: #4a5568;
        }

        .bg-gray-750 {
            background-color: #2d374a;
        }

        .bg-blue-950 {
            background-color: #1e3a8a;
        }

        .bg-red-950 {
            background-color: #7f1d1d;
        }

        .bg-red-900 {
            background-color: #991b1b;
        }

        /* Holiday cells styling */
        .holiday-cell {
            background-color: #991b1b !important;
            border-color: #dc2626;
        }

        .holiday-cell .holiday-badge {
            background-color: #dc2626 !important;
            color: white;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.8;
            }
        }

        /* Smooth scrollbar */
        .overflow-auto::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .overflow-auto::-webkit-scrollbar-track {
            background: #374151;
            border-radius: 4px;
        }

        .overflow-auto::-webkit-scrollbar-thumb {
            background: #6b7280;
            border-radius: 4px;
        }

        .overflow-auto::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }

        #map {
    height: 300px;
    width: 100%;
    border-radius: 8px;
}
    .x-cloak {
        display: none !important; 
        }

    </style>
</head>

<body>
    @include('sweetalert::alert')
    <!-- Header -->
    <div class="ml-64">
        <header class="bg-white dark:bg-darkbg shadow-sm ">
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Hello
                        {{ explode(' ', Auth::user()->nama)[0] }}</h1>
                    <p class="text-gray-600 dark:text-white">Good Morning</p>
                </div>

                <div class="flex items-center space-x-4">
                    {{-- jam --}}
                    <div 
                        x-data="{ time: new Date().toLocaleTimeString('id-ID', { hour12: false }) }" 
                        x-init="setInterval(() => { 
                            time = new Date().toLocaleTimeString('id-ID', { hour12: false }) 
                        }, 1000)"
                        class="flex items-center px-3 py-1 rounded-lg 
                            bg-gray-100 text-gray-800 
                            dark:bg-gray-800 dark:text-gray-100
                            text-sm font-semibold tracking-wider"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-4 h-4 mr-2 text-gray-600 dark:text-gray-300" 
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span x-text="time" class=""></span>
                        <span class="ml-1">WIB</span>
                        
                    </div>


                    <div class="flex items-center space-x-3">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                            alt="Profile" class="w-8 h-8 rounded-full">
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ explode(' ', Auth::user()->nama)[0] }}</p>
                        </div>

                        {{-- dropdown card --}}
                        <div class="relative inline-flex" x-data="{ showMenu: false }" @click.away="showMenu = false" @click="showMenu = !showMenu">
                            <span
                                class="inline-flex divide-x divide-gray-300 overflow-hidden rounded border border-gray-300 bg-white shadow-sm"
                            >
                                <button
                                type="button"
                                class="px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 hover:text-gray-900 focus:relative"
                                >
                                Admin
                                </button>

                                <button
                                type="button"
                                class="px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 hover:text-gray-900 focus:relative"
                                aria-label="Menu"
                                >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.5"
                                    stroke="currentColor"
                                    class="size-4"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                                </button>
                            </span>
                            {{-- dropdown --}}
                            <div
                                x-show="showMenu"
                                class="absolute end-0 top-12 z-auto w-56 divide-y divide-gray-200 overflow-hidden rounded border border-gray-300 bg-white shadow-sm"
                            >
                                <div>
                                
                                <a
                                    href="#"
                                    class="block px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 hover:text-gray-900"
                                    role="menuitem"
                                >
                                    Ganti Password
                                </a>
                                </div>
                                <button
                                type="button"
                                class="block w-full px-3 py-2 text-left text-sm font-medium text-red-700 transition-colors hover:bg-red-50"
                                >
                                Logout
                                </button>
                            </div>
                            </div>

                    </div>
                </div>
            </div>
        </header>
        
    </div>
    @include('livewire.sidebar')
    {{ $slot }}

    {{-- dark mode --}}
    <div class="fixed bottom-6 left-6 z-50 " x-on:click="darkMode = !darkMode">
            <button  
                class="flex items-center bg-white shadow-md space-x-2 dark:bg-darkbg dark:shadow-lg shadow-gray-200 dark:shadow-gray-900/40 border-gray-200 dark:border-gray-700 border rounded-full px-4 py-2  transition-shadow duration-1000 ease-in-out ">
                <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"
                        clip-rule="evenodd"></path>
                </svg>
                <span class="text-sm text-gray-600">Light</span>

                <div class="w-6 h-3 bg-gray-200 rounded-full relative shadow-sm  border-grayColor">
                    <div class="w-3 h-3 dark:bg-white bg-darkbg rounded-full absolute  top-0 shadow-sm border border-grayColor "
                        x-bind:class="darkMode ? 'right-0' : 'left-0'"></div>
                </div>

                <span class="text-sm text-gray-400">Dark</span>
            </button>
        </div>
</body>

</html>
