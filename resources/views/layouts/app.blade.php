<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'MAGANGNUSA — Jalur Pengalaman Industri Mahasiswa' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-800 min-h-screen flex flex-col justify-between">
    <!-- Banner Simulasi / Demo -->
    <div class="bg-amber-500 text-slate-900 text-xs sm:text-sm font-medium py-1.5 px-4 text-center border-b border-amber-600 flex items-center justify-center gap-2">
        <span class="inline-block w-2 h-2 rounded-full bg-amber-900 animate-pulse"></span>
        <span><strong>MODE EVALUASI / DATA SIMULASI:</strong> Pilot Program Studi Sistem Informasi UIN Sultan Syarif Kasim Riau. Seluruh data berlabel simulasi.</span>
    </div>

    <!-- Header / Navbar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-xl text-indigo-700 tracking-tight">
                        <svg class="w-8 h-8 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                        <span>MAGANG<span class="text-slate-900">NUSA</span></span>
                    </a>
                    <span class="hidden sm:inline-block text-xs bg-indigo-50 text-indigo-700 font-semibold px-2 py-0.5 rounded-full border border-indigo-200">MVP Irisan 1</span>
                </div>

                <nav class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition">Beranda</a>
                    <a href="{{ route('peluang.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition flex items-center gap-1">
                        <span>Cari Magang</span>
                    </a>

                    @auth
                        @if (auth()->user()->isMahasiswa())
                            <a href="{{ route('mahasiswa.lamaran.index') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition">
                                Pelacakan & Simpanan
                            </a>
                            <a href="{{ route('mahasiswa.evaluasi.index') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition">
                                Evaluasi Kelayakan
                            </a>
                        @elseif (auth()->user()->isAdminProdi())
                            <a href="{{ route('admin-prodi.verifikasi.index') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition">
                                Verifikasi
                            </a>
                            <a href="{{ route('admin-prodi.aturan.index') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition">
                                Aturan Akademik
                            </a>
                        @endif

                        <div class="flex items-center gap-3 border-l border-slate-200 pl-4">
                            <a href="{{ auth()->user()->getDashboardUrl() }}" class="inline-flex items-center gap-2 text-sm font-medium px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 transition">
                                <span>{{ auth()->user()->name }}</span>
                                <span class="text-xs bg-indigo-200 text-indigo-900 px-1.5 py-0.5 rounded font-mono">{{ auth()->user()->role_label }}</span>
                            </a>

                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-xs text-rose-600 hover:text-rose-800 font-medium px-2 py-1 rounded hover:bg-rose-50 transition">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center text-sm font-medium px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 shadow-xs transition">
                            Masuk
                        </a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <!-- Notifikasi / Alerts -->
    <main class="mb-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            @if (session('status'))
                <div class="p-4 mb-4 text-sm text-emerald-800 bg-emerald-50 rounded-lg border border-emerald-200" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('success'))
                <div class="p-4 mb-4 text-sm text-emerald-800 bg-emerald-50 rounded-lg border border-emerald-200 flex items-center gap-2" role="alert">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 mb-4 text-sm text-rose-800 bg-rose-50 rounded-lg border border-rose-200" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 mb-4 text-sm text-rose-800 bg-rose-50 rounded-lg border border-rose-200" role="alert">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-16 py-8 text-slate-500 text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <p class="font-medium text-slate-700">MAGANGNUSA — Platform Jalur Pengalaman Industri Mahasiswa</p>
                <p class="text-xs text-slate-400 mt-0.5">Pilot: Sistem Informasi · UIN Sultan Syarif Kasim Riau</p>
            </div>
            <div class="text-xs text-slate-400 text-center sm:text-right">
                <p>Spesifikasi Eksekusi MVP v0.1 · 2026</p>
                <p class="mt-0.5">Eligibility Lens deterministik & kontrol akses server-side.</p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
