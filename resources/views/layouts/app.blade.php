<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CokroTani - @yield('title', 'Sustainable Farming')</title>
    <link rel="icon" type="image/png" href="{{ asset('storage/home/logohijauu.png') }}">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        [x-cloak] { display: none !important; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50">

   <nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <a href="{{ route('home') }}" class="flex items-center space-x-2">

                <img src="{{ asset('storage/home/logohijauu.png') }}" alt="Logo" class="h-9 w-auto">
                <span class="text-xl font-bold text-green-600">CokroTani</span>
            </a>


            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-green-600 transition {{ request()->routeIs('home') ? 'text-green-600 font-semibold' : '' }}">
                    Home
                </a>

                <a href="{{ route('blog.index') }}" class="text-gray-700 hover:text-green-600 transition {{ request()->routeIs('blog.*') ? 'text-green-600 font-semibold' : '' }}">
                    Blog
                </a>

                <a href="{{ route('peta.index') }}" class="text-gray-700 hover:text-green-600 transition {{ request()->routeIs('peta.*') ? 'text-green-600 font-semibold' : '' }}">
                    Peta
                </a>



                
                @auth
                    @if(in_array(auth()->user()->role, ['admin_provinsi', 'admin_wilayah']))

                        <a href="{{ route('komoditas.index') }}" class="text-gray-700 hover:text-green-600 transition {{ request()->routeIs('komoditas.*') ? 'text-green-600 font-semibold' : '' }}">
                            Komoditas
                        </a>
                    @endif
                @endauth

                {{-- Bagian user --}}
                @auth

                    @if(auth()->user()->role === 'admin_provinsi')
                        <a href="{{ route('admin.dashboard') }}" 
                           class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                           Dashboard
                        </a>
                    @else

                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center text-gray-700 hover:text-green-600 transition focus:outline-none">
                                <span class="mr-2">👤 {{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="open" x-cloak @click.away="open = false"
                                class="absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-lg py-1 z-50"
                                x-transition>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-green-50">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        Login
                    </a>
                @endauth
            </div>


            <div class="md:hidden flex items-center">
                <button id="mobile-menu-button" class="text-gray-700 hover:text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t transition-all duration-300 ease-in-out">
        <div class="px-4 py-3 space-y-1">
            <a href="{{ route('home') }}" class="block text-gray-700 hover:bg-green-50 hover:text-green-600 px-3 py-2 rounded-md">Home</a>
            <a href="{{ route('blog.index') }}" class="block text-gray-700 hover:bg-green-50 hover:text-green-600 px-3 py-2 rounded-md">Blog</a>
            <a href="{{ route('peta.index') }}" class="block text-gray-700 hover:bg-green-50 hover:text-green-600 px-3 py-2 rounded-md">Peta</a>

            @auth
                @if(in_array(auth()->user()->role, ['admin_provinsi', 'admin_wilayah']))
                    <a href="{{ route('komoditas.index') }}" class="block text-gray-700 hover:bg-green-50 hover:text-green-600 px-3 py-2 rounded-md">
                        Komoditas
                    </a>
                @endif

                <div class="border-t pt-2 mt-2">
                    <p class="px-3 py-2 text-gray-700 font-medium">👤 {{ auth()->user()->name }}</p>


                    @if(auth()->user()->role === 'admin_provinsi')
                        <a href="{{ route('admin.dashboard') }}" 
                           class="block text-white bg-green-600 hover:bg-green-700 px-3 py-2 rounded-md text-center transition">
                           Dashboard
                        </a>
                    @else

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 text-gray-700 hover:bg-green-50 hover:text-green-600 rounded-md">
                                Logout
                            </button>
                        </form>
                    @endif
                </div>
            @else
                <a href="{{ route('login') }}" class="block text-gray-700 hover:bg-green-50 hover:text-green-600 px-3 py-2 rounded-md">
                    Login
                </a>
            @endauth
        </div>
    </div>
</nav>



    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-green-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">CokroTani</h3>
                    <p class="text-green-100">
                        Solusi monitoring keputusan distribusi pupuk untuk pertanian berkelanjutan di Jawa Timur.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-green-100 hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('blog.index') }}" class="text-green-100 hover:text-white transition">Blog</a></li>
                        <li><a href="{{ route('peta.index') }}" class="text-green-100 hover:text-white transition">Peta</a></li>
                        @auth
                        @if(in_array(auth()->user()->role, ['admin_provinsi', 'admin_wilayah']))
                        <li><a href="{{ route('komoditas.index') }}" class="text-green-100 hover:text-white transition">Komoditas</a></li>
                       @endif
                        @endauth
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <p class="text-green-100 mb-2">Email: cokrotani@gmail.com</p>
                    <p class="text-green-100">Phone: +62 882-2612-0048</p>
                </div>
            </div>
            <div class="border-t border-green-700 mt-8 pt-8 text-center text-green-100">
                <p>&copy; {{ date('Y') }} CokroTani. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>

        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>