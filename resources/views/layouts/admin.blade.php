<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - CokroTani</title>
     <link rel="icon" type="image/png" href="{{ asset('storage/home/logohijauu.png') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <style>
        /* Smooth transition saat resize */
        .sidebar-transition {
            transition: all 0.3s ease;
        }

        /* ===== Desktop (default) ===== */
        aside.sidebar h2 {
            font-size: 1.5rem;
        }

        aside.sidebar p {
            font-size: 0.875rem;
        }

        /* ===== Tablet view ===== */
        @media (max-width: 992px) {
            aside.sidebar {
                width: 200px;
            }

            aside.sidebar h2 {
                font-size: 1.25rem;
            }

            aside.sidebar p {
                font-size: 0.8rem;
            }
        }

        /* ===== Mobile view ===== */
        @media (max-width: 768px) {
            aside.sidebar {
                width: 90px !important;
            }

            aside.sidebar .p-6 {
                padding: 0.8rem !important;
                text-align: center;
            }

            aside.sidebar h2 {
                font-size: 0.9rem;
                margin-bottom: 0.2rem;
            }

            aside.sidebar p {
                font-size: 0.7rem;
            }

            aside.sidebar nav a {
                justify-content: center !important;
                padding: 0.6rem 0 !important;
            }

            aside.sidebar svg {
                width: 20px;
                height: 20px;
                margin-right: 0 !important;
            }

            /* Sembunyikan label teks menu */
            aside.sidebar .text-label {
                display: none !important;
            }

            /* Tapi tetap tampilkan header di atas (Admin Panel + AgriFertilizer) */
            aside.sidebar .p-6 .text-label {
                display: block !important;
            }
        }

        /* ===== Tombol Logout ===== */
        aside.sidebar form button {
            display: flex;
            align-items: center;
            width: 100%;
            color: white;
            background: transparent;
            border: none;
            padding: 0.75rem 1.25rem;
            font-size: inherit;
            text-align: left;
            transition: background 0.2s ease;
        }

        aside.sidebar form button:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        @media (max-width: 768px) {
            aside.sidebar form button {
                justify-content: center;
                padding: 0.5rem 0;
            }

            aside.sidebar form button .text-label {
                display: none;
            }

            aside.sidebar form button svg {
                width: 20px;
                height: 20px;
            }
        }

        /* ====================== TOOLTIP ====================== */

        /* Default: tooltip tidak aktif di desktop */
        .menu-icon::after,
        .menu-icon::before {
            display: none;
        }

        /* Tooltip hanya aktif di mobile */
        @media (max-width: 768px) {
            .menu-icon {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            /* Bubble tooltip */
            .menu-icon::after {
                content: attr(data-tooltip);
                position: absolute;
                left: 80px; /* disesuaikan dengan lebar sidebar mobile */
                background-color: rgba(0, 0, 0, 0.85);
                color: white;
                padding: 4px 8px;
                border-radius: 6px;
                font-size: 0.7rem;
                white-space: nowrap;
                opacity: 0;
                transform: translateY(-50%);
                top: 50%;
                pointer-events: none;
                transition: opacity 0.2s ease;
                display: block;
                z-index: 50;
            }

            /* Panah kecil tooltip */
            .menu-icon::before {
                content: "";
                position: absolute;
                left: 72px;
                top: 50%;
                transform: translateY(-50%);
                border-width: 5px;
                border-style: solid;
                border-color: transparent rgba(0, 0, 0, 0.85) transparent transparent;
                opacity: 0;
                transition: opacity 0.2s ease;
                display: block;
                z-index: 50;
            }

            /* Saat hover, tooltip muncul */
            .menu-icon:hover::after,
            .menu-icon:hover::before {
                opacity: 1;
            }
        }
    </style>
</head>

<body class="font-sans antialiased bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="sidebar sidebar-transition bg-green-800 text-white flex-shrink-0 w-64">
            <div class="p-6">
                <h2 class="font-bold text-label">Admin Panel</h2>
                <p class="text-green-200 text-sm text-label">CokroTani</p>
            </div>

            <nav class="mt-6">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" 
                   data-tooltip="Dashboard" 
                   class="menu-icon flex items-center px-6 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-green-700 border-l-4 border-white' : 'hover:bg-green-700' }} transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                    <span class="text-label">Dashboard</span>
                </a>

                <!-- Blog -->
                <a href="{{ route('admin.blogs.index') }}" 
                   data-tooltip="Blog" 
                   class="menu-icon flex items-center px-6 py-3 {{ request()->routeIs('admin.blogs.*') ? 'bg-green-700 border-l-4 border-white' : 'hover:bg-green-700' }} transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z">
                        </path>
                    </svg>
                    <span class="text-label">Blog</span>
                </a>


                <a href="{{ route('admin.users.index') }}" data-tooltip="Kelola User" class="menu-icon flex items-center px-6 py-3 {{ request()->routeIs('admin.users.*') ? 'bg-green-700 border-l-4 border-white' : 'hover:bg-green-700' }} transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m0-4a4 4 0 110-8 4 4 0 010 8z"></path>
                    </svg>
                    <span class="text-label">Kelola User</span>
                </a>

                <!-- Menu Baru untuk Admin Provinsi -->
                @if (Auth::user()->role === 'admin_provinsi')
                    <!-- Alokasi Pupuk -->
                    <a href="{{ route('admin.alokasi-pupuk.index') }}" 
                       data-tooltip="Alokasi Pupuk" 
                       class="menu-icon flex items-center px-6 py-3 {{ request()->routeIs('admin.alokasi-pupuk.*') ? 'bg-green-700 border-l-4 border-white' : 'hover:bg-green-700' }} transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <span class="text-label">Alokasi Pupuk</span>
                    </a>

                    <!-- Simulasi AHP -->
                    <a href="{{ route('admin.simulasi.index') }}" 
                       data-tooltip="Simulasi AHP" 
                       class="menu-icon flex items-center px-6 py-3 {{ request()->routeIs('admin.simulasi.*') ? 'bg-green-700 border-l-4 border-white' : 'hover:bg-green-700' }} transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                            </path>
                        </svg>
                        <span class="text-label">Simulasi AHP</span>
                    </a>

                    <!-- AHP & TOPSIS -->
                    <a href="{{ route('admin.ahp-topsis.index') }}" 
                       data-tooltip="AHP & TOPSIS" 
                       class="menu-icon flex items-center px-6 py-3 {{ request()->routeIs('admin.ahp-topsis.*') ? 'bg-green-700 border-l-4 border-white' : 'hover:bg-green-700' }} transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                        <span class="text-label">AHP & TOPSIS</span>
                    </a>
                @endif

                <!-- Lihat Website -->
                <a href="{{ route('home') }}" 
                   data-tooltip="Lihat Website" 
                   class="menu-icon flex items-center px-6 py-3 hover:bg-green-700 transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                    <span class="text-label">Lihat Website</span>
                </a>

                <a href="{{ route('admin.profile') }}" data-tooltip="My Profile" class="menu-icon flex items-center px-6 py-3 {{ request()->routeIs('admin.profile') ? 'bg-green-700 border-l-4 border-white' : 'hover:bg-green-700' }} transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5.121 17.804A8 8 0 1118.364 4.561 8 8 0 015.12 17.804zM12 14a4 4 0 100-8 4 4 0 000 8zm0 2c-2.67 0-8 1.337-8 4v2h16v-2c0-2.663-5.33-4-8-4z" />
                    </svg>
                    <span class="text-label">My Profile</span>
                </a>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                            data-tooltip="Logout" 
                            class="menu-icon flex items-center w-full px-6 py-3 hover:bg-green-700 transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                        <span class="text-label">Logout</span>
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm">
                <div class="px-6 py-4 flex justify-between items-center">
                    <h1 class="text-2xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600">{{ Auth::user()->name }}</span>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
