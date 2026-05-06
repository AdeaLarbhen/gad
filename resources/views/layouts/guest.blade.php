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
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex items-center justify-center px-4 py-8 bg-[#0f2f6b]">
            <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden border border-blue-100">
                <div class="bg-[#1e3a8a] text-white px-8 py-6 text-center">
                    <a href="/" class="inline-flex flex-col items-center gap-2">
                        <img src="{{ asset('images/mswdlogo.jpg') }}" alt="MSWD Logo" class="h-14 w-14 rounded-md bg-white p-1">
                        <span class="text-sm font-semibold tracking-wide">MSWD GAD SYSTEM</span>
                    </a>
                </div>

                <div class="px-8 py-7">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
