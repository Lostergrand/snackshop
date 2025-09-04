<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script type="module" src="https://cdn.jsdelivr.net/npm/@google/model-viewer/dist/model-viewer.min.js"></script>
        <title>Document</title>

            <!-- Подключение стилей через Vite или готовый CSS -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        @endif
    </head>
    <body class="min-h-screen flex flex-col">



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



        <!-- Фильтры -->

        <!-- Фильтры -->
        <div x-data="{ 
                category: 'all',
                selectedDesktop: '',
                selectedMobile: '',
                categories: [
                    { key: 'all', label: 'Alles' },
                    { key: 'chocolate', label: 'Schokoriegel' },
                    { key: 'drinks', label: 'Getränke' },
                    { key: 'chips', label: 'Chips' },
                    { key: 'cookies', label: 'Kekse' },
                    { key: 'icecream', label: 'Eis' },
                    { key: 'candy', label: 'Bonbons' },
                    { key: 'nuts', label: 'Nüsse' },
                    { key: 'coffee', label: 'Kaffee' },
                    { key: 'tea', label: 'Tee' }
                ] 
            }" 
            class="container mx-auto px-6 pt-6">

            <div class="flex flex-wrap justify-center gap-2 mb-6">

                <!-- Всегда Alles -->
                <button 
                    @click="category = 'all'; selectedDesktop=''; selectedMobile=''" 
                    :class="category === 'all' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'"
                    class="px-4 py-2 rounded-lg font-semibold transition">
                    Alles
                </button>

                <!-- ПК кнопки: только Schokoriegel и Getränke -->
                <template x-for="cat in categories" :key="cat.key">
                    <button 
                        x-show="['chocolate','drinks'].includes(cat.key)" 
                        @click="category = cat.key; selectedDesktop='';" 
                        :class="category === cat.key ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'"
                        class="hidden lg:inline-block px-4 py-2 rounded-lg font-semibold transition">
                        <span x-text="cat.label"></span>
                    </button>
                </template>

                <!-- ПК select (lg+) -->
                <div class="relative hidden lg:inline-block">
                    <select x-ref="desktopSelect" 
                        class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 font-semibold"
                        @change="if ($event.target.value) { 
                            category = $event.target.value; 
                            selectedDesktop = categories.find(c => c.key === $event.target.value).label; 
                        }">
                        <option value="">Mehr...</option>
                        <template x-for="cat in categories" :key="cat.key">
                            <option x-show="!['all','chocolate','drinks'].includes(cat.key)" 
                                :value="cat.key" 
                                x-text="cat.label">
                            </option>
                        </template>
                    </select>
                    
                </div>

                <!-- Мобильный / планшет select (< lg) -->
                <div class="relative lg:hidden">
                    <select x-ref="mobileSelect" 
                        class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 font-semibold"
                        @change="if ($event.target.value) { 
                            category = $event.target.value; 
                            selectedMobile = categories.find(c => c.key === $event.target.value).label; 
                        }">
                        <option value="">Mehr...</option>
                        <template x-for="cat in categories" :key="cat.key">
                            <option x-show="cat.key !== 'all'" 
                                :value="cat.key" 
                                x-text="cat.label">
                            </option>
                        </template>
                    </select>
                    
                </div>

            </div>

    <!-- ТВОИ КАРТОЧКИ ДОЛЖНЫ БЫТЬ ВНУТРИ ЭТОГО ЖЕ x-data -->
    

        <!-- Контейнер с карточками -->
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 text-center px-6 pt-6">
            
            

        <!-- Bounty -->
        <div x-data="{ showDescription: false }"
            x-show="category === 'all' || category === 'chocolate'"
            class="w-full max-w-sm mx-auto border border-gray-200 rounded-2xl p-4 
                    shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1 
                    relative overflow-hidden"
            style="background-image: url('/baground_images/chocolate-small.svg'); background-repeat: repeat; background-size: 32px 32px;">

            <!-- Полупрозрачный слой -->
            <div class="absolute inset-0 bg-white/90 z-0"></div>

            <div class="relative z-10 flex flex-col h-full">
                <!-- Заголовок и цена -->
                <div class="flex justify-between font-bold">
                    <h2 class="text-lg md:text-xl mb-4 text-gray-800">Bounty</h2>
                    <h2>3.39€</h2>
                </div>

                <hr class="text-gray-400/50">

                <!-- Изображение -->
                <div class="flex-1 flex items-center justify-center bg-white">
                    <img src="{{ asset('product_images/bounty.jpeg') }}" alt="Bounty" class="w-full h-40 object-contain">
                </div>

                <hr class="text-gray-400/50">

                <!-- Кнопка показать ингредиенты -->
                <button @click="showDescription = !showDescription"
                        class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold"
                        x-text="showDescription ? 'Zutaten schließen' : 'Produktinformationen'">
                </button>
            </div>

            <!-- Overlay с ингредиентами и нутриентами -->
            <div x-show="showDescription"
                x-transition
                @click="showDescription = false"
                @click.away="showDescription = false"
                class="absolute inset-0 bg-white/95 z-20 p-6 flex flex-col items-start justify-start text-gray-800 text-sm md:text-base rounded-2xl shadow-lg overflow-auto cursor-pointer">

                <p><strong>Herkunftsland:</strong> Deutschland</p>

                <hr class="my-2 border-gray-300 w-full">

                <p><strong>Nährwert pro 100g:</strong></p>
                <ul class="list-disc list-inside ml-1 text-left">
                    <li>Brennwert: 37,3 kcal / 158 kJ</li>
                    <li>Fett: 0,0 g</li>
                    <li>davon gesättigte Fettsäuren: 0,0 g</li>
                    <li>Kohlenhydrate: 9,2 g</li>
                    <li>davon Zucker: 9,2 g</li>
                    <li>Eiweiß: 0,0 g</li>
                    <li>Salz: 0,04 g</li>
                </ul>

                <hr class="my-2 border-gray-300 w-full">

                <p><strong>Zutaten:</strong></p>
                <ul class="list-disc list-inside ml-1 text-left">
                    <li>Orangensaftkonzentrat (2,2 %)</li>
                    <li>Zitronensaftkonzentrat (0,8 %)</li>
                    <li>Aroma Koffein</li>
                </ul>
            </div>
        </div>






            <!-- Snickers -->
            <div x-data="{ showDescription: false }"
            x-show="category === 'all' || category === 'chocolate'"
            class="w-full max-w-sm mx-auto border border-gray-200 rounded-2xl p-4 
                    shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1 
                    relative overflow-hidden"
            style="background-image: url('/baground_images/chocolate-small.svg'); background-repeat: repeat; background-size: 32px 32px;">

            <!-- Полупрозрачный слой -->
            <div class="absolute inset-0 bg-white/90 z-0"></div>

            <div class="relative z-10 flex flex-col h-full">
                <!-- Заголовок и цена -->
                <div class="flex justify-between font-bold">
                    <h2 class="text-lg md:text-xl mb-4 text-gray-800">Snickers</h2>
                    <h2>3.39€</h2>
                </div>

                <hr class="text-gray-400/50">

                <!-- Изображение -->
                <div class="flex-1 flex items-center justify-center bg-white">
                    <img src="{{ asset('product_images/snickers.jpeg') }}" alt="Snickers" class="w-full h-40 object-contain">
                </div>

                <hr class="text-gray-400/50">

                <!-- Кнопка показать ингредиенты -->
                <button @click="showDescription = !showDescription"
                        class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold"
                        x-text="showDescription ? 'Zutaten schließen' : 'Produktinformationen'">
                </button>
            </div>

            <!-- Overlay с ингредиентами и нутриентами -->
            <div x-show="showDescription"
                x-transition
                @click="showDescription = false"
                @click.away="showDescription = false"
                class="absolute inset-0 bg-white/95 z-20 p-6 flex flex-col items-start justify-start text-gray-800 text-sm md:text-base rounded-2xl shadow-lg overflow-auto cursor-pointer">

                <p><strong>Herkunftsland:</strong> Deutschland</p>

                <hr class="my-2 border-gray-300 w-full">

                <p><strong>Nährwert pro 100g:</strong></p>
                <ul class="list-disc list-inside ml-1 text-left">
                    <li>Brennwert: 37,3 kcal / 158 kJ</li>
                    <li>Fett: 0,0 g</li>
                    <li>davon gesättigte Fettsäuren: 0,0 g</li>
                    <li>Kohlenhydrate: 9,2 g</li>
                    <li>davon Zucker: 9,2 g</li>
                    <li>Eiweiß: 0,0 g</li>
                    <li>Salz: 0,04 g</li>
                </ul>

                <hr class="my-2 border-gray-300 w-full">

                <p><strong>Zutaten:</strong></p>
                <ul class="list-disc list-inside ml-1 text-left">
                    <li>Orangensaftkonzentrat (2,2 %)</li>
                    <li>Zitronensaftkonzentrat (0,8 %)</li>
                    <li>Aroma Koffein</li>
                </ul>
            </div>
        </div>

            <!-- Capri-Sun -->
        <div x-data="{ showDescription: false }"
            x-show="category === 'all' || category === 'drinks'"
            class="w-full max-w-sm mx-auto border border-gray-200 rounded-2xl p-4 
                    shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1 
                    relative overflow-hidden"
            style="background-image: url('/baground_images/drink.svg'); background-repeat: repeat; background-size: 32px 32px;">

            <!-- Полупрозрачный слой -->
            <div class="absolute inset-0 bg-white/90 z-0"></div>

            <div class="relative z-10 flex flex-col h-full">
                <!-- Заголовок и цена -->
                <div class="flex justify-between font-bold">
                    <h2 class="text-lg md:text-xl mb-4 text-gray-800">Capri-Sun</h2>
                    <h2>3.39€</h2>
                </div>

                <hr class="text-gray-400/50">

                <!-- Изображение -->
                <div class="flex-1 flex items-center justify-center bg-white">
                    <img src="{{ asset('product_images/capri-sun.jpeg') }}" alt="Capri-Sun" class="w-full h-40 object-contain">
                </div>

                <hr class="text-gray-400/50">

                <!-- Кнопка показать ингредиенты -->
                <button @click="showDescription = !showDescription"
                        class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold"
                        x-text="showDescription ? 'Zutaten schließen' : 'Produktinformationen'">
                </button>
            </div>

            <!-- Overlay с ингредиентами и нутриентами -->
            <div x-show="showDescription"
                x-transition
                @click="showDescription = false"
                @click.away="showDescription = false"
                class="absolute inset-0 bg-white/95 z-20 p-6 flex flex-col items-start justify-start text-gray-800 text-sm md:text-base rounded-2xl shadow-lg overflow-auto cursor-pointer">

                <p><strong>Herkunftsland:</strong> Deutschland</p>

                <hr class="my-2 border-gray-300 w-full">

                <p><strong>Nährwert pro 100g:</strong></p>
                <ul class="list-disc list-inside ml-1 text-left">
                    <li>Brennwert: 37,3 kcal / 158 kJ</li>
                    <li>Fett: 0,0 g</li>
                    <li>davon gesättigte Fettsäuren: 0,0 g</li>
                    <li>Kohlenhydrate: 9,2 g</li>
                    <li>davon Zucker: 9,2 g</li>
                    <li>Eiweiß: 0,0 g</li>
                    <li>Salz: 0,04 g</li>
                </ul>

                <hr class="my-2 border-gray-300 w-full">

                <p><strong>Zutaten:</strong></p>
                <ul class="list-disc list-inside ml-1 text-left">
                    <li>Orangensaftkonzentrat (2,2 %)</li>
                    <li>Zitronensaftkonzentrat (0,8 %)</li>
                    <li>Aroma Koffein</li>
                </ul>
            </div>
        </div>

        <!-- Spezi -->
                    <div x-data="{ showDescription: false }"
            x-show="category === 'all' || category === 'drinks'"
            class="w-full max-w-sm mx-auto border border-gray-200 rounded-2xl p-4 
                    shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1 
                    relative overflow-hidden"
            style="background-image: url('/baground_images/drink.svg'); background-repeat: repeat; background-size: 32px 32px;">

            <!-- Полупрозрачный слой -->
            <div class="absolute inset-0 bg-white/90 z-0"></div>

            <div class="relative z-10 flex flex-col h-full">
                <!-- Заголовок и цена -->
                <div class="flex justify-between font-bold">
                    <h2 class="text-lg md:text-xl mb-4 text-gray-800">Spezi</h2>
                    <h2>3.39€</h2>
                </div>

                <hr class="text-gray-400/50">

                <!-- Изображение -->
                <div class="flex-1 flex items-center justify-center bg-white">
                    <img src="{{ asset('product_images/spezi.jpeg') }}" alt="Capri-Sun" class="w-full h-40 object-contain">
                </div>

                <hr class="text-gray-400/50">

                <!-- Кнопка показать ингредиенты -->
                <button @click="showDescription = !showDescription"
                        class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold"
                        x-text="showDescription ? 'Zutaten schließen' : 'Produktinformationen'">
                </button>
            </div>

            <!-- Overlay с ингредиентами и нутриентами -->
            <div x-show="showDescription"
                x-transition
                @click="showDescription = false"
                @click.away="showDescription = false"
                class="absolute inset-0 bg-white/95 z-20 p-6 flex flex-col items-start justify-start text-gray-800 text-sm md:text-base rounded-2xl shadow-lg overflow-auto cursor-pointer">

                <p><strong>Herkunftsland:</strong> Deutschland</p>

                <hr class="my-2 border-gray-300 w-full">

                <p><strong>Nährwert pro 100g:</strong></p>
                <ul class="list-disc list-inside ml-1 text-left">
                    <li>Brennwert: 37,3 kcal / 158 kJ</li>
                    <li>Fett: 0,0 g</li>
                    <li>davon gesättigte Fettsäuren: 0,0 g</li>
                    <li>Kohlenhydrate: 9,2 g</li>
                    <li>davon Zucker: 9,2 g</li>
                    <li>Eiweiß: 0,0 g</li>
                    <li>Salz: 0,04 g</li>
                </ul>

                <hr class="my-2 border-gray-300 w-full">

                <p><strong>Zutaten:</strong></p>
                <ul class="list-disc list-inside ml-1 text-left">
                    <li>Orangensaftkonzentrat (2,2 %)</li>
                    <li>Zitronensaftkonzentrat (0,8 %)</li>
                    <li>Aroma Koffein</li>
                </ul>
            </div>
        </div>

            <!-- Milky Way -->
        <div x-data="{ showDescription: false }"
            x-show="category === 'all' || category === 'chocolate'"
            class="w-full max-w-sm mx-auto border border-gray-200 rounded-2xl p-4 
                    shadow-lg hover:shadow-2xl transition transform hover:-translate-y-1 
                    relative overflow-hidden"
            style="background-image: url('/baground_images/chocolate-small.svg'); background-repeat: repeat; background-size: 32px 32px;">

            <!-- Полупрозрачный слой -->
            <div class="absolute inset-0 bg-white/90 z-0"></div>

            <div class="relative z-10 flex flex-col h-full">
                <!-- Заголовок и цена -->
                <div class="flex justify-between font-bold">
                    <h2 class="text-lg md:text-xl mb-4 text-gray-800">Milky Way</h2>
                    <h2>3.39€</h2>
                </div>

                <hr class="text-gray-400/50">

                <!-- Изображение -->
                <div class="flex-1 flex items-center justify-center bg-white">
                    <img src="{{ asset('product_images/milkyWay.jpeg') }}" alt="Milky Way" class="w-full h-40 object-contain">
                </div>

                <hr class="text-gray-400/50">

                <!-- Кнопка показать ингредиенты -->
                <button @click="showDescription = !showDescription"
                        class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold"
                        x-text="showDescription ? 'Zutaten schließen' : 'Produktinformationen'">
                </button>
            </div>

            <!-- Overlay с ингредиентами и нутриентами -->
            <div x-show="showDescription"
                x-transition
                @click="showDescription = false"
                @click.away="showDescription = false"
                class="absolute inset-0 bg-white/95 z-20 p-6 flex flex-col items-start justify-start text-gray-800 text-sm md:text-base rounded-2xl shadow-lg overflow-auto cursor-pointer">

                <p><strong>Herkunftsland:</strong> Deutschland</p>

                <hr class="my-2 border-gray-300 w-full">

                <p><strong>Nährwert pro 100g:</strong></p>
                <ul class="list-disc list-inside ml-1 text-left">
                    <li>Brennwert: 37,3 kcal / 158 kJ</li>
                    <li>Fett: 0,0 g</li>
                    <li>davon gesättigte Fettsäuren: 0,0 g</li>
                    <li>Kohlenhydrate: 9,2 g</li>
                    <li>davon Zucker: 9,2 g</li>
                    <li>Eiweiß: 0,0 g</li>
                    <li>Salz: 0,04 g</li>
                </ul>

                <hr class="my-2 border-gray-300 w-full">

                <p><strong>Zutaten:</strong></p>
                <ul class="list-disc list-inside ml-1 text-left">
                    <li>Orangensaftkonzentrat (2,2 %)</li>
                    <li>Zitronensaftkonzentrat (0,8 %)</li>
                    <li>Aroma Koffein</li>
                </ul>
            </div>
        </div>
        
        </div>
    </div>

        <!-- Футер -->
        <footer class="bg-gray-800 text-white p-4  mt-auto">
            <div class="container mx-auto text-center">
                &copy; {{ date('Y') }} {{ config('app.name', 'Школьный киоск') }}. Alle Rechte vorbehalten.
            </div>
        </footer>



    </body>
</html>