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
        <div class="min-h-screen lg:grid lg:grid-cols-5 bg-green-50">
            <!-- Photo slideshow: large screens only. Add slides by adding entries below. -->
            @php
                $slides = [
                    ['login-hero2.jpg', 'World Animal Day: Some familiar faces don\'t sit in classrooms. Meet some of the animals who share our campus with us.', 'lg:object-left'],
                    ['login-hero3.jpg', 'Biscuit, Kamia Cat: an orange and white cat resting among plants.', null],
                    ['login-hero4.jpg', 'Savannah, Kamia Dog: a black and white dog looking up.', 'lg:object-right'],
                    ['login-hero5.jpg', 'Chuggs, CFA Dog: a cream-colored dog sleeping on a tiled floor.', null],
                    ['login-hero6.jpg', 'Juju, SUB Cat: an orange cat being held by a student.', 'lg:object-left'],
                    ['login-hero7.jpg', 'Coby, SUB Cat: a white cat with black ears lying on a ledge.', null],
                    ['login-hero8.jpg', 'Small choices can make campus safer for them. Slow down and stay alert when driving around campus. Check under and around parked vehicles before moving. Give animals space, especially when they are resting, eating, or scared. Avoid chasing, teasing, startling, or forcing interaction.', 'lg:object-left'],
                    ['login-hero.jpg', 'An orange and white cat sitting on the grass.', null],
                ];
            @endphp
            {{-- Phones/tablets: 3:2 banner above the form (whole image visible). Large screens: full-height side panel. --}}
            <section class="relative overflow-hidden bg-green-950 aspect-[3/2] max-h-[33vh] sm:max-h-[45vh] w-full lg:col-span-3 lg:aspect-auto lg:max-h-none"
                     aria-roledescription="carousel" aria-label="Campus animals"
                     x-data="{
                         active: 0,
                         loaded: 1,
                         count: {{ count($slides) }},
                         playing: ! window.matchMedia('(prefers-reduced-motion: reduce)').matches,
                         typing: false,
                         timer: null,
                         start() { this.stop(); if (this.playing && ! this.typing) { this.timer = setInterval(() => this.show((this.active + 1) % this.count), 6000); } },
                         stop() { clearInterval(this.timer); },
                         show(index) { this.active = index; this.loaded = Math.max(this.loaded, index + 1); },
                         go(index) { this.show(index); this.start(); },
                     }"
                     x-init="start()" @mouseenter="stop()" @mouseleave="start()"
                     @focusin.window="if ($event.target.matches('input, select, textarea')) { typing = true; stop(); }"
                     @focusout.window="typing = false; start()">
                @foreach ($slides as [$file, $alt, $position])
                    <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $loop->first ? 'opacity-100' : 'opacity-0' }}"
                         :class="active === {{ $loop->index }} ? '!opacity-100' : '!opacity-0'"
                         role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ count($slides) }}"
                         :aria-hidden="active !== {{ $loop->index }}">
                        {{-- Only the current and next slide are downloaded, so the form loads fast on mobile data. --}}
                        <img @if ($loop->first) src="{{ asset('images/'.$file) }}" @else :src="loaded >= {{ $loop->index }} ? '{{ asset('images/'.$file) }}' : null" @endif
                             alt="{{ $alt }}" class="h-full w-full object-cover {{ $position ?? 'lg:object-center' }}">
                    </div>
                @endforeach

                <div class="absolute bottom-2 sm:bottom-4 lg:bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-0.5 rounded-full bg-black/45 px-2 py-0.5 backdrop-blur-sm">
                    @foreach ($slides as $slide)
                        <button type="button" @click="go({{ $loop->index }})" aria-label="Show slide {{ $loop->iteration }}"
                                :aria-current="active === {{ $loop->index }}"
                                class="group p-1.5 rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            <span class="block h-2.5 rounded-full transition-all duration-300 {{ $loop->first ? 'w-6 bg-white' : 'w-2.5 bg-white/50' }}"
                                  :class="active === {{ $loop->index }} ? '!w-6 !bg-white' : '!w-2.5 !bg-white/50 group-hover:!bg-white/80'"></span>
                        </button>
                    @endforeach
                </div>
            </section>

            <div class="lg:col-span-2 flex flex-col justify-center items-center px-4 py-6 sm:py-10">
                <div class="text-center">
                    <img src="{{ asset('images/logo.svg') }}" alt="" class="hidden sm:block mx-auto h-16 w-16 mb-3">
                    <div class="text-sm text-gray-600">University of the Philippines Diliman</div>
                    <h1 class="text-2xl font-bold text-green-800">UP Diliman Paw-rtal</h1>
                    <div class="text-sm text-green-900">Campus Animal Tracking and Monitoring System</div>
                </div>

                <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                    {{ $slot }}
                </div>

                <p class="mt-6 text-xs text-gray-500 text-center max-w-md">
                    Slideshow graphics by CAPWA UP. Demo animal photos from Wikimedia Commons (CC0, CC BY 2.0, CC BY-SA 4.0). Authors and links are listed in CREDITS.md.
                </p>
            </div>
        </div>
    </body>
</html>
