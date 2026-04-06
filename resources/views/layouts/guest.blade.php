<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-blue-100 via-white to-blue-200">
    <div class="min-h-screen flex items-center justify-center">

        <div class="w-full max-w-md bg-white/80 backdrop-blur-md shadow-xl rounded-2xl p-8">
            
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Register Anggota Perpustakaan DUCK IN LIBRARY
                </h1>
                <p class="text-sm text-gray-500">
                    Silakan login atau daftar
                </p>
            </div>

            {{ $slot }}

        </div>

    </div>
</body>
</html>
