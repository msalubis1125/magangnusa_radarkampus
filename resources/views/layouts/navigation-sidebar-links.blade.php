@php
    $currentRoute = request()->route()?->getName() ?? '';
    $isMahasiswaLogbook = str_contains($currentRoute, 'logbook');
    $activeClass = 'bg-[#0066CC] text-white font-bold shadow-xs';
    $inactiveClass = 'text-slate-300 hover:bg-slate-800 hover:text-white font-medium';
@endphp

@if (auth()->user()->isMahasiswa())
    <!-- Menu Mahasiswa -->
    <div class="px-2 pb-1.5 text-3xs font-bold uppercase tracking-wider text-slate-400">
        Navigasi Mahasiswa
    </div>

    <a href="{{ route('mahasiswa.dashboard') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'mahasiswa.dashboard') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span>Dashboard Utama</span>
    </a>

    <!-- Menu Smart Schedule & Logbook 960 Jam (MBKM 20 SKS) -->
    <a href="{{ route('mahasiswa.logbook.index') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ $isMahasiswaLogbook ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span class="font-bold truncate">Logbook MBKM (960 Jam)</span>
    </a>

    <a href="{{ route('peluang.index') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'peluang.') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <span>Cari Lowongan Magang</span>
    </a>

    <a href="{{ route('mahasiswa.lamaran.index') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ (str_starts_with($currentRoute, 'mahasiswa.lamaran.') && !$isMahasiswaLogbook) ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
        </svg>
        <span>Status Lamaran Saya</span>
    </a>

    <a href="{{ route('mahasiswa.evaluasi.index') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'mahasiswa.evaluasi.') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
        <span>Cek Kelayakan Akademik</span>
    </a>

    <a href="{{ route('mahasiswa.profil.edit') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'mahasiswa.profil.') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        <span>Profil Mahasiswa</span>
    </a>

@elseif (auth()->user()->isAdminProdi())
    <!-- Menu Admin Prodi -->
    <div class="px-2 pb-1.5 text-3xs font-bold uppercase tracking-wider text-slate-400">
        Menu Program Studi
    </div>

    <a href="{{ route('admin-prodi.dashboard') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'admin-prodi.dashboard') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span>Dashboard Prodi</span>
    </a>

    <a href="{{ route('admin-prodi.verifikasi.index') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'admin-prodi.verifikasi.') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span>Verifikasi Lowongan</span>
    </a>

    <a href="{{ route('admin-prodi.aturan.index') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'admin-prodi.aturan.') && !str_contains($currentRoute, 'create-ai') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
        <span>Aturan Akademik</span>
    </a>

    <a href="{{ route('admin-prodi.aturan.create-ai') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_contains($currentRoute, 'create-ai') ? 'bg-purple-700 text-white font-bold shadow-xs' : 'text-purple-300 hover:bg-slate-800 hover:text-white font-medium' }}">
        <svg class="w-4 h-4 shrink-0 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
        </svg>
        <span>Ekstraksi AI Gemini</span>
    </a>

    <a href="{{ route('peluang.index') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <span>Katalog Publik</span>
    </a>

@elseif (auth()->user()->isDosen())
    <!-- Menu Dosen Pembimbing -->
    <div class="px-2 pb-1.5 text-3xs font-bold uppercase tracking-wider text-slate-400">
        Navigasi Dosen Pembimbing
    </div>

    @php
        $demoTokenApproved = 'itb-letter-sample-token-2026';
        $demoTokenPending = 'itb-pending-dosen-token-2026';
    @endphp

    <a href="{{ route('dosen.logbook', $demoTokenApproved) }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'dosen.logbook') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span class="font-bold leading-snug">Validasi Logbook 960J</span>
    </a>

    <a href="{{ route('dosen.review', $demoTokenPending) }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'dosen.review') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
        <span class="font-semibold leading-snug">Pengesahan (Gate 03)</span>
    </a>

    <a href="{{ route('dosen.evaluasi', $demoTokenApproved) }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'dosen.evaluasi') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
        <span class="font-semibold leading-snug">Evaluasi Akhir (Gate 05)</span>
    </a>

    <a href="{{ route('surat.tugas', $demoTokenApproved) }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'surat.tugas') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <span class="font-semibold truncate">Surat Tugas Resmi</span>
    </a>

    <a href="{{ route('transkrip.resmi', $demoTokenApproved) }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'transkrip.resmi') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
        </svg>
        <span class="font-semibold truncate">Transkrip Sah 20 SKS</span>
    </a>

    <a href="{{ route('peluang.index') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'peluang.') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <span>Katalog Magang Industri</span>
    </a>

@elseif (auth()->user()->isPerusahaan())
    <!-- Menu Perusahaan -->
    <div class="px-2 pb-1.5 text-3xs font-bold uppercase tracking-wider text-slate-400">
        Menu Perusahaan Mitra
    </div>

    <a href="{{ route('perusahaan.dashboard') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'perusahaan.dashboard') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span>Dashboard Perusahaan</span>
    </a>

    <a href="{{ route('perusahaan.pelamar.index') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'perusahaan.pelamar.') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <span>Pelamar Magang Masuk</span>
    </a>

    <a href="{{ route('perusahaan.peluang.index') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ ($currentRoute === 'perusahaan.peluang.index') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
        </svg>
        <span>Kelola Lowongan Saya</span>
    </a>

    <a href="{{ route('perusahaan.peluang.create') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'perusahaan.peluang.create') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        <span>Pasang Lowongan Baru</span>
    </a>

    <a href="{{ route('perusahaan.profil.edit') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'perusahaan.profil.') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        <span>Profil &amp; Instansi</span>
    </a>

@elseif (auth()->user()->isAdminSistem())
    <!-- Menu Admin Sistem -->
    <div class="px-2 pb-1.5 text-3xs font-bold uppercase tracking-wider text-slate-400">
        Menu Sistem
    </div>

    <a href="{{ route('admin-sistem.dashboard') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'admin-sistem.dashboard') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
        <span>Dashboard &amp; Audit Trail</span>
    </a>

    <a href="{{ route('admin-sistem.integrasi') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ str_starts_with($currentRoute, 'admin-sistem.integrasi') ? $activeClass : $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span>Konsol Integrasi &amp; API</span>
    </a>

    <a href="{{ route('peluang.index') }}" 
        class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition {{ $inactiveClass }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <span>Lihat Katalog Publik</span>
    </a>
@endif
