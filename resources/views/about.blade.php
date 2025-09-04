<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

                <!-- Подключение стилей через Vite или готовый CSS -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        @endif
</head>
<body class="flex flex-col min-h-screen">

    <!-- Шапка -->
        <header class="bg-blue-600 text-white p-4 shadow-md">
            <div class="container mx-auto flex justify-between items-center">
                <!-- Лого -->

                <a href="{{ url('/') }}" class="flex items-center">
                    <img src="/logo.png" alt="Snackalicious" class="h-10"> <!-- меняешь путь и высоту -->
                </a>

                <!-- Меню (desktop) -->
                <nav class="hidden md:flex space-x-6">
                    <a href="{{ url('/') }}" class="hover:underline">Startseite</a>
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

        <main>
            <!--  -->
        </main>


                <!-- Футер -->
        <footer class="bg-gray-800 text-white p-4  mt-auto">
            <div class="container mx-auto text-center">
                &copy; {{ date('Y') }} {{ config('app.name', 'Школьный киоск') }}. Alle Rechte vorbehalten.
            </div>
        </footer>
</body>
</html>