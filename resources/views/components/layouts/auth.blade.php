<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Welcome to HR-Management Website</title>
    @vite(['resources/css/app.css', 'resources/js/notyf.js'])
    <link rel="stylesheet" href="{{ secure_asset('build/assets/app-KO2PqGO3.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('build/assets/app-l0sNRNKZ.js') }}">
    {{-- icon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="h-screen p-5 dark:bg-darkbg">
    <div class="flex h-full">
        <div class="w-3/5 bg-primary-5% dark:bg-white rounded-3xl p-20 pr-0">
            <div class="h-full w-full bg-transparent">
                <img src="{{ asset('assets/images/auth/side-left.png') }}" alt=""
                    class="h-full w-full object-cover object-top rounded-bl-4xl rounded-tl-4xl dark:hidden">
                <img src="{{ asset('assets/images/auth/side-left-dark.png') }}" alt=""
                    class="h-full w-full object-cover object-top rounded-bl-4xl rounded-tl-4xl hidden dark:block">
            </div>
        </div>
        <div class="w-2/5 flex flex-col justify-center dark:text-white ">
            {{ $slot }}
        </div>
    </div>
</body>

</html>