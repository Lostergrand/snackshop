<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Школьный киоск') }}</title>

        <!-- Подключение стилей через Vite или готовый CSS -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        @endif

    </head>

    <body class="bg-gray-100 dark:bg-gray-900 font-sans antialiased flex flex-col min-h-screen">

        <header class="bg-blue-600 text-white p-4 shadow-md">
            <div class="container mx-auto flex justify-between items-center">
                <!-- Лого -->
                <a href="{{ url('/') }}" class="flex items-center">
                    <img src="/logo.png" alt="Snackalicious" class="h-10"> <!-- меняешь путь и высоту -->
                </a>

                <!-- Меню (desktop) -->
                <nav class="hidden md:flex space-x-6">
                    <a href="{{ url('/') }}" class="hover:underline">   Startseite</a>
                    <a href="{{ url('/products') }}" class="hover:underline">Produkte</a>
                    <a href="{{ url('/about') }}" class="hover:underline">Über uns</a>
                </nav>

                <!-- Бургер (мобильный) -->
                <div x-data="{ open: false }" class="md:hidden">
                    <!-- Кнопка -->
                    <button @click="open = true" class="focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <!-- Задний фон (полупрозрачный) -->
                    <div x-show="open" 
                        x-transition.opacity
                        @click="open = false"
                        class="fixed inset-0 bg-black/20 bg-opacity-10 z-40">
                    </div>

                    <!-- Панель справа -->
                    <div x-show="open"
                        x-transition:enter="transition transform duration-300"
                        x-transition:enter-start="translate-x-full"
                        x-transition:enter-end="translate-x-0"
                        x-transition:leave="transition transform duration-300"
                        x-transition:leave-start="translate-x-0"
                        x-transition:leave-end="translate-x-full"
                        class="fixed top-0 right-0 h-full w-auto bg-blue-700 text-white shadow-lg z-50 p-6">

                        <!-- Кнопка закрытия -->
                        <button @click="open = false" class="mb-6 focus:outline-none">
                            ✖ Schließen
                        </button>

                        <!-- Ссылки -->
                        <nav class="flex flex-col space-y-4">
                            <a href="{{ url('/') }}" class="hover:bg-blue-500 rounded p-2">Startseite</a>
                            <a href="{{ url('/products') }}" class="hover:bg-blue-500 rounded p-2">Produkte</a>
                            <a href="{{ url('/about') }}" class="hover:bg-blue-500 rounded p-2">Über uns</a>
                        </nav>
                    </div>
                </div>
            </div>
        </header>









        <!-- Основная секция -->
        <main class="flex-1 container mx-auto p-6 flex flex-col justify-center items-center text-center">
            <h2 class="text-4xl font-bold mb-4 text-gray-900 dark:text-gray-100">
                Willkommen bei {{ config('app.name', 'Snackalicious') }}
            </h2>
            <p class="text-lg mb-6 text-gray-700 dark:text-gray-300">
                Entdecke unsere leckeren Snacks und Getränke für die Schule. Bei uns kannst du ganz einfach deine Lieblingsprodukte ansehen, auswählen und bestellen.
            </p>

                        <div 
                x-data="{ 
                    activeSlide: 0, 
                    slides: [
                        '/product_images/test.jpg', 
                        '/images/slider/promo2.jpg', 
                        '/images/slider/team.jpg'
                    ] 
                }"
                x-init="setInterval(() => { activeSlide = (activeSlide + 1) % slides.length }, 5000)"
                class="relative w-full max-w-6xl p-10 mx-auto overflow-hidden rounded-2xl shadow-lg h-[400px]"  
            >
                <!-- Слайды -->
                <template x-for="(slide, index) in slides" :key="index">
                    <div
                        x-show="activeSlide === index"
                        x-transition:enter="transition ease-out duration-700"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-500"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute inset-0 inset-0 flex justify-center items-center bg-gray-100"
                    >
                        <img :src="slide" alt="" class="w-full h-full object-contain">
                    </div>
                </template>

                <!-- Кнопки -->
                <button 
                    @click="activeSlide = (activeSlide - 1 + slides.length) % slides.length" 
                    class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/70 hover:bg-white p-2 rounded-full shadow"
                >
                    ‹
                </button>
                <button 
                    @click="activeSlide = (activeSlide + 1) % slides.length" 
                    class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/70 hover:bg-white p-2 rounded-full shadow"
                >
                    ›
                </button>

                <!-- Точки -->
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
                    <template x-for="(slide, index) in slides" :key="index">
                        <button 
                            @click="activeSlide = index"
                            :class="activeSlide === index ? 'bg-white w-4' : 'bg-white/60 w-2'"
                            class="h-2 rounded-full transition-all"
                        ></button>
                    </template>
                </div>
            </div>


            <div class="flex flex-wrap justify-center gap-4 p-4">
                <a href="{{ url('/products') }}" class="px-6 py-3 bg-green-600 text-white rounded hover:bg-green-700 transition">
                    Produkte ansehen
                </a>
                <a href="{{ url('/about') }}" class="px-6 py-3 bg-gray-600 text-white rounded hover:bg-gray-700 transition">
                    Über uns
                </a>
            </div>
        </main>

        <!-- Футер -->
        <footer class="bg-gray-800 text-white p-4 mt-6">
            <div class="container mx-auto text-center">
                &copy; {{ date('Y') }} {{ config('app.name', 'Школьный киоск') }}. Alle Rechte vorbehalten.
            </div>
        </footer>

    </body>
</html>
