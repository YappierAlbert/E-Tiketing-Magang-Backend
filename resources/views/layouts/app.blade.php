<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'E-Tiketing') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="icon" type="image/png" href="{{ asset('images/Favicon.png') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @auth
                {{-- Navbar --}}
                @include('layouts.navigation')
                {{-- Sidebar + Content --}}
                <div class="flex">
                    <x-sidebar />
                    <main class="flex-1 p-6">
                        @if(session('success'))
                            <div
                                class="m-6 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if(session('error'))
                            <div
                                class="m-6 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3">
                                {{ session('error') }}
                            </div>
                        @endif
                        {{ $slot }}
                    </main>
                </div>
            @else
                {{ $slot }}
            @endauth
        </div>
    </body>
</html>
