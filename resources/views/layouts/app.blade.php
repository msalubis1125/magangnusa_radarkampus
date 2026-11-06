<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'MAGANGNUSA — Jalur Pengalaman Industri Mahasiswa' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full font-sans antialiased text-slate-800 bg-slate-50" x-data="{ sidebarOpen: false }">

    @auth
        <!-- ========================================== -->
        <!-- LAYOUT DASHBOARD SIDEBAR (PENGGUNA MASUK)  -->
        <!-- ========================================== -->

        <!-- 1. Off-Canvas Sidebar untuk Mobile (Layar HP) -->
        <div x-show="sidebarOpen" class="relative z-50 lg:hidden" role="dialog" aria-modal="true" style="display: none;">
            <div x-show="sidebarOpen" 
                x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/80 backdrop-blur-xs"
                @click="sidebarOpen = false"></div>

            <div class="fixed inset-0 flex">
                <div x-show="sidebarOpen" 
                    x-transition:enter="transition ease-in-out duration-300 transform"
                    x-transition:enter-start="-translate-x-full"
                    x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition ease-in-out duration-300 transform"
                    x-transition:leave-start="translate-x-0"
                    x-transition:leave-end="-translate-x-full"
                    class="relative mr-16 flex w-full max-w-xs flex-1">
                    
                    <div class="flex flex-col flex-1 bg-slate-900 px-6 pb-6 pt-5">
                        <div class="flex items-center justify-between mb-6">
                            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-bold text-xl text-white tracking-tight">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-indigo-400 flex items-center justify-center text-white shadow-md">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                    </svg>
                                </div>
                                <span>MAGANG<span class="text-indigo-400">NUSA</span></span>
                            </a>
                            <button type="button" @click="sidebarOpen = false" class="text-slate-400 hover:text-white p-1">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Menu Navigasi Mobile -->
                        <nav class="flex-1 space-y-1">
                            @include('layouts.navigation-sidebar-links')
                        </nav>

                        <!-- Profil & Keluar Mobile -->
                        <div class="pt-4 border-t border-slate-800 mt-auto">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold text-sm">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-3xs text-slate-400 truncate">{{ auth()->user()->role_label }}</p>
                                </div>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full py-2 px-3 rounded-lg bg-slate-800 hover:bg-rose-900/60 text-slate-300 hover:text-white text-xs font-semibold transition flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Keluar dari Akun</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Static Sidebar Desktop (Layar Komputer/Laptop) -->
        <aside class="hidden lg:fixed lg:inset-y-0 lg:flex lg:w-64 lg:flex-col bg-slate-900 border-r border-slate-800 z-30">
            <div class="flex flex-col flex-1 px-5 py-6">
                <!-- Brand Logo -->
                <div class="flex items-center gap-3 mb-8 px-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-extrabold text-xl text-white tracking-tight">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-indigo-400 flex items-center justify-center text-white shadow-lg shadow-indigo-500/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <div>
                            <span class="block leading-none">MAGANG<span class="text-indigo-400">NUSA</span></span>
                            <span class="text-3xs text-slate-400 font-medium tracking-normal mt-1 block">Jalur Magang Industri</span>
                        </div>
                    </a>
                </div>

                <!-- Peran Label Pill -->
                <div class="px-2 mb-6">
                    <div class="p-2.5 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-between">
                        <div class="min-w-0">
                            <span class="text-3xs uppercase tracking-wider text-slate-400 font-bold block">Ruang Kerja</span>
                            <span class="text-xs font-bold text-white truncate block">{{ auth()->user()->role_label }}</span>
                        </div>
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-xs shadow-emerald-400/50"></span>
                    </div>
                </div>

                <!-- Navigasi Menu Vertikal -->
                <nav class="flex-1 space-y-1.5 overflow-y-auto">
                    @include('layouts.navigation-sidebar-links')
                </nav>

                <!-- Profil Pengguna & Tombol Keluar (Bawah Sidebar) -->
                <div class="pt-4 border-t border-slate-800 mt-auto">
                    <div class="p-2.5 rounded-xl bg-slate-800/50 mb-3 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white font-extrabold flex items-center justify-center text-xs shrink-0 shadow-xs">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-3xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" 
                            class="w-full py-2.5 px-3 rounded-xl text-slate-400 hover:text-rose-400 hover:bg-slate-800 text-xs font-semibold transition flex items-center justify-center gap-2 border border-slate-800 hover:border-slate-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- 3. Area Konten Utama (Kanan Sidebar) -->
        <div class="lg:pl-64 flex flex-col flex-1 min-h-screen">
            
            <!-- Topbar Header -->
            <header class="bg-white border-b border-slate-200 sticky top-0 z-20 shadow-2xs">
                <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                    
                    <!-- Tombol Hamburger Mobile -->
                    <div class="flex items-center gap-3">
                        <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 text-slate-600 hover:text-slate-900 rounded-lg hover:bg-slate-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <span class="text-xs font-bold text-slate-700 hidden sm:inline-block">
                            Portal Pilot: Sistem Informasi UIN Suska Riau
                        </span>
                    </div>

                    <!-- Shortcut Cepat di Kanan Topbar -->
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-2xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                            <span>DATA SIMULASI</span>
                        </span>

                        <a href="{{ route('peluang.index') }}" 
                            class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <span>Lihat Katalog Magang</span>
                        </a>

                        <a href="{{ route('home') }}" class="text-xs text-slate-500 hover:text-slate-800 font-medium px-2 py-1">
                            Beranda Publik
                        </a>
                    </div>
                </div>
            </header>

            <!-- Notifikasi & Pesan Flash -->
            <main class="flex-1">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                    @if (session('status'))
                        <div class="p-4 mb-4 text-xs font-semibold text-emerald-800 bg-emerald-50 rounded-xl border border-emerald-200 flex items-center gap-2" role="alert">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="p-4 mb-4 text-xs font-semibold text-emerald-800 bg-emerald-50 rounded-xl border border-emerald-200 flex items-center gap-2" role="alert">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="p-4 mb-4 text-xs font-semibold text-rose-800 bg-rose-50 rounded-xl border border-rose-200 flex items-center gap-2" role="alert">
                            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="p-4 mb-4 text-xs text-rose-800 bg-rose-50 rounded-xl border border-rose-200" role="alert">
                            <strong class="font-bold block mb-1">Periksa kembali data Anda:</strong>
                            <ul class="list-disc pl-5 space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                {{ $slot }}
            </main>

            <!-- Footer Minimalis -->
            <footer class="bg-white border-t border-slate-200 mt-16 py-6 text-slate-400 text-2xs">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-3">
                    <p class="font-medium text-slate-600">MAGANGNUSA &copy; 2026 — Jalur Pengalaman Industri Mahasiswa</p>
                    <p>Pilot: Prodi Sistem Informasi · UIN Sultan Syarif Kasim Riau</p>
                </div>
            </footer>
        </div>

    @else
        <!-- ========================================== -->
        <!-- LAYOUT PUBLIK (PENGUNJUNG / TAMU BELUM LOGIN) -->
        <!-- ========================================== -->
        <div class="min-h-screen flex flex-col justify-between">
            <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16 items-center">
                        <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-extrabold text-xl text-indigo-700 tracking-tight">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-indigo-400 flex items-center justify-center text-white shadow-md">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                </svg>
                            </div>
                            <span>MAGANG<span class="text-slate-900">NUSA</span></span>
                        </a>

                        <nav class="flex items-center gap-4">
                            <a href="{{ route('home') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition">Beranda</a>
                            <a href="{{ route('peluang.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition">Cari Magang</a>
                            <a href="{{ route('login') }}" class="text-xs font-semibold px-4 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 shadow-xs transition">
                                Masuk ke Akun
                            </a>
                        </nav>
                    </div>
                </div>
            </header>

            <main class="mb-auto">
                {{ $slot }}
            </main>

            <footer class="bg-white border-t border-slate-200 mt-16 py-8 text-slate-400 text-xs text-center">
                <p class="font-medium text-slate-600">MAGANGNUSA — Platform Pengalaman Industri Mahasiswa</p>
                <p class="mt-1">Pilot: Sistem Informasi · UIN Sultan Syarif Kasim Riau</p>
            </footer>
        </div>
    @endauth

    <!-- Livewire Scripts -->
    @livewireScripts
</body>
</html>
