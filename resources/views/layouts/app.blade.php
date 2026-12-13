<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" href="{{ asset('images/logo.svg') }}" type="image/svg+xml">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div x-data="{ open: false }" class="min-h-screen bg-gray-100 md:flex">
            @include('layouts.navigation')

            <div class="flex-1 min-w-0">
                <!-- Page Heading -->
                <header class="bg-white shadow flex items-center gap-3 px-4 sm:px-6 py-4">
                    <button @click="open = ! open" class="md:hidden p-2 rounded text-green-800 hover:bg-green-50" aria-label="Toggle menu">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    </button>
                    <div class="flex-1 min-w-0">
                        {{ $header ?? '' }}
                    </div>
                    <div class="hidden sm:block text-right text-sm leading-tight">
                        <div class="font-medium text-gray-800">{{ Auth::user()->name }}</div>
                        <div class="text-gray-500">{{ Auth::user()->role?->role_name ?? 'No role' }}</div>
                    </div>
                </header>

                <!-- Page Content -->
                <main>
                    @if (session('status'))
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                            <div class="rounded-md bg-green-50 border border-green-200 px-4 py-3 text-green-800">{{ session('status') }}</div>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                            <div class="rounded-md bg-red-50 border border-red-200 px-4 py-3 text-red-700">{{ session('error') }}</div>
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
