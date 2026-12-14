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
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen lg:landscape:grid lg:landscape:grid-cols-3 bg-green-50">
            {{-- Phones/tablets: 3:2 banner above the form. Large landscape screens: full-height side panel, cropped at 15% from the left so the text stays visible. --}}
            <section class="relative overflow-hidden bg-green-950 aspect-[3/2] max-h-[33vh] sm:max-h-[45vh] w-full lg:landscape:col-span-2 lg:landscape:aspect-auto lg:landscape:max-h-none">
                <img src="{{ asset('images/login-hero.jpg') }}"
                     alt="World Animal Day: Some familiar faces don't sit in classrooms. Meet some of the animals who share our campus with us."
                     class="absolute inset-0 h-full w-full object-cover lg:landscape:object-[15%_center]">
            </section>

            <div class="flex flex-col justify-center items-center px-4 py-6 sm:py-10">
                <div class="text-center">
                    <img src="{{ asset('images/logo.svg') }}" alt="" class="hidden sm:block mx-auto h-16 w-16 mb-3">
                    <div class="text-sm text-gray-600">University of the Philippines Diliman</div>
                    <h1 class="text-2xl font-bold text-green-800">UP Diliman Paw-rtal</h1>
                    <div class="text-sm text-green-900">Campus Animal Tracking and Monitoring System</div>
                </div>

                <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
