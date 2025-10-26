<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-t">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Tambahkan Alpine.js -->
        <script src="//unpkg.com/alpinejs" defer></script>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- 
          File layout ini sekarang membungkus halaman Form Dispensasi dan Halaman Login.
          Logo di navbar <nav> akan muncul di halaman form.
          Logo di <div class="min-h-screen..."> akan muncul di halaman login/register.
        -->

        <!-- Slot utama (untuk Form Dispensasi) -->
        @if (request()->routeIs('dispensation.create'))
            {{ $slot }}
        
        <!-- Layout untuk Halaman Login/Register -->
        @else
            <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-indigo-100 via-white to-blue-100">
                <div>
                    <a href="/">
                        <!-- LOGO DIPERBARUI KE logo.png -->
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-24 h-auto mx-auto">
                    </a>
                </div>

                <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white/95 shadow-2xl overflow-hidden rounded-2xl border border-gray-200/80 backdrop-blur-lg">
                    {{ $slot }}
                </div>
            </div>
        @endif
    </body>
</html>

