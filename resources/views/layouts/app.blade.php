<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'MAGANGNUSA — Jalur Pengalaman Industri Mahasiswa' }}</title>

    <!-- Favicon Brand MAGANGNUSA (Cache-Busted & Multi-Resolution) -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/brand/favicon-16x16.png') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/brand/favicon-192x192.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|jetbrains-mono:400,500,600&display=swap" rel="stylesheet" />

    <!-- Leaflet GIS Map Assets -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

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
                                <div class="w-10 h-10 rounded-2xl bg-white p-1.5 border border-slate-200/80 flex items-center justify-center shrink-0 shadow-md">
                                    <img src="{{ asset('images/brand/magangnusa-mark.svg') }}" alt="MAGANGNUSA Mark" class="w-full h-full object-contain">
                                </div>
                                <span class="font-black text-lg text-white tracking-tight">MAGANG<span class="text-brand-teal-500">NUSA</span></span>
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
                    <a href="{{ route('home') }}" class="flex items-center gap-3 font-extrabold text-xl text-white tracking-tight group">
                        <div class="w-11 h-11 rounded-2xl bg-white p-1.5 border border-slate-200/80 flex items-center justify-center shrink-0 shadow-md group-hover:border-[#0066CC]/50 transition">
                            <img src="{{ asset('images/brand/magangnusa-mark.svg') }}" alt="MAGANGNUSA Mark" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <span class="block leading-none font-black text-base text-white">MAGANG<span class="text-brand-teal-500">NUSA</span></span>
                            <span class="text-4xs text-slate-400 font-bold tracking-wider uppercase mt-1 block">Jalur Magang Industri</span>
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
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 text-slate-600 hover:text-slate-900 rounded-lg hover:bg-slate-100 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <span class="text-xs font-bold text-slate-700 hidden sm:inline-block truncate max-w-xs md:max-w-md">
                            Portal Nasional Magang Industri · Skala Lintas Jurusan
                        </span>
                    </div>

                    <!-- Shortcut & Profil Pengguna (Canva Page 2 Navbar Controls) -->
                    <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                        <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-2xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                            <span>DATA SIMULASI</span>
                        </span>

                        <a href="{{ route('peluang.index') }}" 
                            class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1.5 rounded-xl bg-blue-50 text-[#0066CC] hover:bg-blue-100 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <span>Katalog</span>
                        </a>

                        <!-- Bookmark Icon (Canva) -->
                        <a href="{{ auth()->user()->isMahasiswa() ? route('mahasiswa.lamaran.index') : route('peluang.index') }}" 
                            class="p-2 text-slate-500 hover:text-[#0066CC] hover:bg-slate-100 rounded-xl transition" title="Peluang Tersimpan & Lamaran">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                        </a>

                        <!-- Notification Bell with Dropdown (Interactive Alpine) -->
                        <div class="relative" x-data="{ notifOpen: false }" @click.outside="notifOpen = false">
                            <button type="button" @click="notifOpen = !notifOpen" 
                                class="p-2 text-slate-500 hover:text-[#0066CC] hover:bg-slate-100 rounded-xl transition relative" title="Notifikasi Sistem">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                <span class="absolute top-1 right-1 w-4 h-4 bg-[#0066CC] text-white text-[9px] font-black rounded-full flex items-center justify-center border-2 border-white shadow-xs">
                                    3
                                </span>
                            </button>

                            <!-- Dropdown Menu Notifikasi -->
                            <div x-show="notifOpen" 
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-xl border border-slate-200 py-3 z-50 divide-y divide-slate-100"
                                style="display: none;">
                                
                                <div class="px-4 py-2 flex items-center justify-between">
                                    <span class="text-xs font-black text-[#0A2540]">Notifikasi Sistem MBKM</span>
                                    <span class="text-4xs font-mono font-bold bg-blue-50 text-[#0066CC] px-2 py-0.5 rounded-full border border-blue-200">3 Baru</span>
                                </div>

                                <div class="divide-y divide-slate-50 max-h-80 overflow-y-auto">
                                    <div class="p-3.5 hover:bg-slate-50 transition flex items-start gap-3">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 mt-1.5 shrink-0"></span>
                                        <div class="min-w-0 flex-1 space-y-0.5">
                                            <p class="text-xs font-bold text-slate-800">Logbook Minggu ke-8 Divalidasi</p>
                                            <p class="text-2xs text-slate-500 leading-tight">Dosen Pembimbing ITB telah memvalidasi 40 jam &amp; mencatat segel SHA-256.</p>
                                            <span class="text-4xs text-slate-400 font-mono block">Hari ini, 09:30 WIB</span>
                                        </div>
                                    </div>

                                    <div class="p-3.5 hover:bg-slate-50 transition flex items-start gap-3">
                                        <span class="w-2 h-2 rounded-full bg-blue-500 mt-1.5 shrink-0"></span>
                                        <div class="min-w-0 flex-1 space-y-0.5">
                                            <p class="text-xs font-bold text-slate-800">Surat Tugas Resmi Diterbitkan</p>
                                            <p class="text-2xs text-slate-500 leading-tight">Nomor B-0881/ITB/STEI/KM.01/2026 telah ditandatangani secara digital.</p>
                                            <span class="text-4xs text-slate-400 font-mono block">Kemarin, 14:15 WIB</span>
                                        </div>
                                    </div>

                                    <div class="p-3.5 hover:bg-slate-50 transition flex items-start gap-3">
                                        <span class="w-2 h-2 rounded-full bg-amber-500 mt-1.5 shrink-0"></span>
                                        <div class="min-w-0 flex-1 space-y-0.5">
                                            <p class="text-xs font-bold text-slate-800">Sinkronisasi Super Tax Deduction PMK 128</p>
                                            <p class="text-2xs text-slate-500 leading-tight">Rekapitulasi 960 jam siap diunduh untuk kelengkapan administrasi fiskal mitra.</p>
                                            <span class="text-4xs text-slate-400 font-mono block">3 hari yang lalu</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="px-4 pt-2 text-center">
                                    @if (auth()->user()->isMahasiswa())
                                        <a href="{{ route('mahasiswa.logbook.index') }}" class="text-2xs font-bold text-[#0066CC] hover:underline">
                                            Buka Schedule &amp; Logbook &rarr;
                                        </a>
                                    @else
                                        <a href="{{ route('peluang.index') }}" class="text-2xs font-bold text-[#0066CC] hover:underline">
                                            Buka Katalog Peluang &rarr;
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- User Profile Dropdown Pill (Interactive Alpine) -->
                        @php
                            $cleanParts = array_values(array_filter(
                                explode(' ', preg_replace('/\s*\[.*?\]/', '', auth()->user()->name)),
                                fn($w) => !in_array(rtrim($w, '.,'), ['Dr', 'Ir', 'Prof', 'Eng', 'H', 'Hj'], true)
                            ));
                            $shortGreetingName = $cleanParts[0] ?? strtok(auth()->user()->name, ' ');
                        @endphp
                        <div class="relative pl-2 border-l border-slate-200" x-data="{ userMenuOpen: false }" @click.outside="userMenuOpen = false">
                            <button type="button" @click="userMenuOpen = !userMenuOpen" 
                                class="flex items-center gap-2 p-1 rounded-xl hover:bg-slate-100 transition focus:outline-none">
                                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-[#0066CC] to-blue-500 text-white font-black flex items-center justify-center text-xs shrink-0 shadow-xs">
                                    {{ strtoupper(substr($shortGreetingName, 0, 1)) }}
                                </div>
                                <div class="text-left hidden sm:block">
                                    <span class="text-xs font-bold text-[#0A2540] block leading-tight">
                                        {{ $shortGreetingName }}
                                    </span>
                                    <span class="text-4xs font-semibold text-slate-400 block leading-tight">
                                        {{ auth()->user()->role_label }}
                                    </span>
                                </div>
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <!-- Dropdown Menu User -->
                            <div x-show="userMenuOpen" 
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-200 py-2 z-50"
                                style="display: none;">
                                
                                <div class="px-4 py-2 border-b border-slate-100">
                                    <p class="text-xs font-bold text-[#0A2540] truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-3xs text-slate-400 truncate font-mono">{{ auth()->user()->email }}</p>
                                    <span class="mt-1 inline-block px-2 py-0.5 rounded text-4xs font-bold bg-blue-50 text-[#0066CC] border border-blue-200">
                                        {{ auth()->user()->role_label }}
                                    </span>
                                </div>

                                <div class="py-1">
                                    @if (auth()->user()->isMahasiswa())
                                        <a href="{{ route('mahasiswa.dashboard') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0066CC]">
                                            Dashboard Utama
                                        </a>
                                        <a href="{{ route('mahasiswa.logbook.index') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0066CC]">
                                            Smart Schedule &amp; Logbook
                                        </a>
                                        <a href="{{ route('mahasiswa.profil.edit') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0066CC]">
                                            Profil &amp; Portofolio
                                        </a>
                                    @elseif (auth()->user()->isPerusahaan())
                                        <a href="{{ route('perusahaan.dashboard') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0066CC]">
                                            Dashboard Perusahaan
                                        </a>
                                        <a href="{{ route('perusahaan.pelamar.index') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0066CC]">
                                            Pelamar Masuk
                                        </a>
                                        <a href="{{ route('perusahaan.profil.edit') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0066CC]">
                                            Pengaturan Instansi
                                        </a>
                                    @elseif (auth()->user()->isDosen())
                                        <a href="{{ route('dosen.logbook', 'itb-letter-sample-token-2026') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0066CC]">
                                            Validasi Logbook (960 Jam)
                                        </a>
                                        <a href="{{ route('dosen.evaluasi', 'itb-letter-sample-token-2026') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0066CC]">
                                            Evaluasi Akhir MBKM (20 SKS)
                                        </a>
                                        <a href="{{ route('dosen.review', 'itb-pending-dosen-token-2026') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0066CC]">
                                            Pengesahan Magang Baru (Gate 03)
                                        </a>
                                    @elseif (auth()->user()->isAdminProdi())
                                        <a href="{{ route('admin-prodi.dashboard') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0066CC]">
                                            Dashboard Prodi
                                        </a>
                                        <a href="{{ route('admin-prodi.verifikasi.index') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0066CC]">
                                            Verifikasi Lowongan
                                        </a>
                                    @elseif (auth()->user()->isAdminSistem())
                                        <a href="{{ route('admin-sistem.dashboard') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0066CC]">
                                            Dashboard &amp; Audit Trail
                                        </a>
                                        <a href="{{ route('admin-sistem.integrasi') }}" class="block px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-blue-50 hover:text-[#0066CC]">
                                            Konsol Integrasi &amp; API
                                        </a>
                                    @endif
                                </div>

                                <div class="pt-1 border-t border-slate-100">
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                            </svg>
                                            <span>Keluar Akun</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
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
            <footer class="bg-white border-t border-slate-200 mt-16 pt-6 pb-16 text-slate-400 text-2xs">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-3">
                    <p class="font-medium text-slate-600">MAGANGNUSA &copy; 2026 — Jalur Pengalaman Industri Mahasiswa</p>
                    <p>Standardisasi MBKM 20 SKS Nasional · Terbuka Lintas Jurusan Seluruh Indonesia</p>
                </div>
            </footer>
        </div>

    @else
        <!-- ========================================== -->
        <!-- LAYOUT PUBLIK (PENGUNJUNG / TAMU BELUM LOGIN - CANVA DESIGN SYSTEM) -->
        <!-- ========================================== -->
        <div class="min-h-screen flex flex-col justify-between" x-data="{ mobileNav: false }">
            <header class="bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40 shadow-xs">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16 items-center">
                        <!-- Brand Identity (Canva Crisp Mark + Typography) -->
                        <div class="flex items-center gap-3">
                            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                                <div class="w-9 h-9 flex items-center justify-center shrink-0">
                                    <img src="{{ asset('images/brand/magangnusa-mark.svg') }}" alt="MAGANGNUSA" class="w-full h-full object-contain">
                                </div>
                                <span class="font-black text-xl text-[#0A2540] tracking-tight whitespace-nowrap">
                                    MAGANG<span class="text-[#0066CC]">NUSA</span>
                                </span>
                            </a>
                        </div>

                        <!-- Navigasi Desktop (Canva Page 1 Style Lengkap) -->
                        <nav class="hidden lg:flex items-center gap-7">
                            <a href="{{ route('home') }}" class="text-xs font-bold {{ request()->routeIs('home') ? 'text-[#0066CC]' : 'text-slate-700 hover:text-[#0066CC]' }} transition">Beranda</a>
                            <a href="{{ route('peluang.index') }}" class="text-xs font-bold {{ request()->routeIs('peluang.*') ? 'text-[#0066CC]' : 'text-slate-700 hover:text-[#0066CC]' }} transition">Peluang Magang</a>
                            <a href="{{ route('home') }}#mitra" class="text-xs font-bold text-slate-700 hover:text-[#0066CC] transition">Mitra Industri</a>
                            <a href="{{ route('home') }}#tata-kelola" class="text-xs font-bold text-slate-700 hover:text-[#0066CC] transition">Tata Kelola 20 SKS</a>
                            <a href="{{ route('home') }}#verifikasi-dokumen" class="text-xs font-bold text-slate-700 hover:text-[#0066CC] transition flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span>Verifikasi Surat</span>
                            </a>
                        </nav>

                        <!-- Action Button & Mobile Toggle (Canva Masuk Button) -->
                        <div class="flex items-center gap-3">
                            <a href="{{ route('login') }}" 
                                class="px-5 py-2.5 rounded-xl border border-[#0066CC] bg-white text-[#0066CC] hover:bg-blue-50 font-bold text-xs shadow-2xs transition-all duration-200 flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#0066CC]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                                <span>Masuk</span>
                            </a>

                            <!-- Mobile Menu Button -->
                            <button @click="mobileNav = !mobileNav" type="button" class="lg:hidden p-2 text-slate-600 hover:text-slate-900 rounded-lg border border-slate-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path x-show="!mobileNav" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                    <path x-show="mobileNav" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" style="display: none;"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Mobile Dropdown Nav -->
                    <div x-show="mobileNav" x-cloak class="lg:hidden border-t border-slate-100 py-3 space-y-2">
                        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Beranda</a>
                        <a href="{{ route('peluang.index') }}" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Peluang Magang</a>
                        <a href="{{ route('home') }}#tata-kelola" class="block px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">Cara Kerja &amp; Tata Kelola</a>
                        <a href="{{ route('home') }}#verifikasi-dokumen" class="block px-3 py-2 rounded-lg text-xs font-semibold text-indigo-600 hover:bg-indigo-50">Verifikasi Surat Tugas</a>
                        <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-xs font-bold text-[#0066CC] hover:bg-blue-50">Masuk ke Portal SSO</a>
                    </div>
                </div>
            </header>

            <main class="mb-auto">
                {{ $slot }}
            </main>

            <!-- Footer Institusional Publik (Canva Deep Navy Design + 4 Akses Portal SSO Lengkap) -->
            <footer class="bg-[#0A2540] text-white pt-14 pb-8 text-xs border-t border-slate-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                        
                        <!-- Kolom 1 & 2 (MD: Col 5): Profil Brand & Kampus Mitra -->
                        <div class="md:col-span-5 space-y-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 rounded-xl bg-white/10 p-1.5 flex items-center justify-center shrink-0">
                                    <img src="{{ asset('images/brand/magangnusa-mark.svg') }}" alt="MAGANGNUSA" class="w-full h-full object-contain">
                                </div>
                                <span class="font-black text-xl text-white tracking-tight">
                                    MAGANG<span class="text-[#02A4A8]">NUSA</span>
                                </span>
                            </div>
                            <p class="text-xs text-slate-300 leading-relaxed max-w-sm">
                                Platform nasional untuk menghubungkan dan menjamin kualitas program magang sesuai standar MBKM 20 SKS. Menyelaraskan kurikulum akademik lintas Jurusan dengan kebutuhan mitra industri terverifikasi.
                            </p>
                            <p class="text-3xs text-slate-400 font-mono">
                                Standardisasi Magang Industri Nasional · Implementasi Pilot STEI ITB &amp; UIN Suska Riau
                            </p>
                        </div>

                        <!-- Kolom 3 (MD: Col 3): Layanan & Tautan Cepat -->
                        <div class="md:col-span-3 space-y-3">
                            <h4 class="font-bold text-white text-xs uppercase tracking-wider text-[#02A4A8]">Tautan Cepat</h4>
                            <ul class="space-y-2 text-xs text-slate-300">
                                <li><a href="{{ route('peluang.index') }}" class="hover:text-white transition">Katalog Lowongan Magang</a></li>
                                <li><a href="{{ route('evaluator.integrasi') }}" class="hover:text-white transition text-[#FABF01] font-bold">Portal Evaluator / Live API &rarr;</a></li>
                                <li><a href="{{ route('home') }}#mitra" class="hover:text-white transition">Mitra Industri Terverifikasi</a></li>
                                <li><a href="{{ route('home') }}#tata-kelola" class="hover:text-white transition">Standar 20 SKS &amp; AI Scheduler</a></li>
                                <li><a href="{{ route('home') }}#verifikasi-dokumen" class="hover:text-white transition">Verifikasi Dokumen Digital</a></li>
                            </ul>
                        </div>

                        <!-- Kolom 4 (MD: Col 4): Akses Portal SSO -->
                        <div class="md:col-span-4 space-y-3">
                            <h4 class="font-bold text-white text-xs uppercase tracking-wider text-[#FABF01]">Akses Portal SSO</h4>
                            <ul class="space-y-2 text-xs text-slate-300">
                                <li><a href="{{ route('login') }}" class="hover:text-white transition flex items-center justify-between"><span>Portal Mahasiswa (NIM Akademik)</span> <span class="text-3xs text-slate-500 font-mono">&rarr;</span></a></li>
                                <li><a href="{{ route('login') }}" class="hover:text-white transition flex items-center justify-between"><span>Portal Dosen Pembimbing</span> <span class="text-3xs text-slate-500 font-mono">&rarr;</span></a></li>
                                <li><a href="{{ route('login') }}" class="hover:text-white transition flex items-center justify-between"><span>Portal Perusahaan Mitra</span> <span class="text-3xs text-slate-500 font-mono">&rarr;</span></a></li>
                                <li><a href="{{ route('login') }}" class="hover:text-white transition flex items-center justify-between"><span>Portal Admin Program Studi</span> <span class="text-3xs text-slate-500 font-mono">&rarr;</span></a></li>
                            </ul>
                        </div>

                    </div>

                    <!-- Baris Bawah: Copyright, Canva Meta Links & Social Media Icons -->
                    <div class="pt-6 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-3xs text-slate-400">
                        <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-4">
                            <p>MAGANGNUSA &copy; 2026. Hak cipta dilindungi undang-undang.</p>
                            <span class="hidden sm:inline text-slate-600">•</span>
                            <div class="flex items-center gap-3 text-slate-400">
                                <a href="{{ route('home') }}#tata-kelola" class="hover:text-white transition">Tentang Kami</a>
                                <span>•</span>
                                <a href="#" class="hover:text-white transition">Kebijakan Privasi</a>
                                <span>•</span>
                                <a href="#" class="hover:text-white transition">Syarat &amp; Ketentuan</a>
                                <span>•</span>
                                <a href="#" class="hover:text-white transition">Bantuan</a>
                            </div>
                        </div>

                        <!-- Pintu Masuk Khusus Evaluator & Juri Lomba (Akses Cepat Pengujian) -->
                        <div class="flex items-center">
                            <a href="{{ route('evaluator.integrasi') }}" 
                               class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-emerald-400 border border-slate-700 text-4xs font-mono transition shadow-xs"
                               title="Pintu Masuk Evaluator &amp; Juri Lomba (Akses Khusus Admin Sistem)">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span>Mode Evaluator: Konsol API &amp; Telemetri &rarr;</span>
                            </a>
                        </div>

                        <!-- Social Media Icons (Canva) -->
                        <div class="flex items-center gap-2.5">
                            <a href="#" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition" title="LinkedIn">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                            <a href="#" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition" title="Instagram">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <a href="#" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition" title="YouTube">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    @endauth

    <!-- Interactive Demo Role Switcher (1-Click Tripartite Impersonation & Pitch Guide) -->
    <x-demo-role-switcher />

    <!-- Livewire Scripts -->
    @livewireScripts
</body>
</html>
