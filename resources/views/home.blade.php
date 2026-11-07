<x-app-layout title="MAGANGNUSA — Platform Nasional Magang Berkualitas Berbasis MBKM">

    <!-- 1. HERO SECTION (CANVA PAGE 1: AIRY, MODERN, TRIPARTITE ECOSYSTEM) -->
    <section class="relative bg-white pt-12 pb-16 lg:pt-16 lg:pb-24 overflow-hidden border-b border-slate-100">
        <!-- Subtle Background Glow / Texture -->
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-blue-50/40 via-sky-50/20 to-transparent pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
                
                <!-- SISI KIRI: Headline, Subtitle, & Interactive Search -->
                <div class="lg:col-span-7 space-y-6 text-left">
                    
                    <!-- Badge Pill Canva: Platform Nasional Magang Berkualitas Berbasis MBKM -->
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold bg-[#0066CC] text-white shadow-xs">
                        <span>Platform Nasional Magang Berkualitas Berbasis MBKM</span>
                    </div>

                    <!-- Main Heading Canva: Magang Terpercaya. Berdampak Nyata. -->
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-[#0A2540] tracking-tight leading-[1.12]">
                        Magang Terpercaya.<br>
                        Berdampak Nyata.
                    </h1>

                    <!-- Subtitle Canva: Menghubungkan Mahasiswa, Kampus, dan Industri -->
                    <p class="text-sm sm:text-base text-slate-600 max-w-xl leading-relaxed">
                        <strong class="text-slate-900 font-bold">MAGANGNUSA</strong> menghubungkan Mahasiswa, Perguruan Tinggi, dan Mitra Industri dalam ekosistem magang yang terverifikasi, terukur, dan sesuai standar MBKM. Cek status dan syarat magang, verifikasi kurikulum 20 SKS MBKM.
                    </p>

                    <!-- Search Input & CTA Buttons (Canva Page 1 Style) -->
                    <div class="pt-2 space-y-3.5 max-w-xl">
                        <!-- Input Pencarian Langsung -->
                        <form action="{{ route('peluang.index') }}" method="GET" class="relative">
                            <div class="relative flex items-center">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <input type="text" name="search"
                                    placeholder="Cari posisi, perusahaan, atau kota" 
                                    class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-sky-300 bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0066CC] focus:border-[#0066CC] shadow-xs transition">
                            </div>
                        </form>

                        <!-- Action Buttons -->
                        <div class="flex flex-wrap items-center gap-3.5 pt-1">
                            <a href="{{ route('peluang.index') }}" 
                                class="px-6 py-3 rounded-xl bg-[#0066CC] hover:bg-blue-700 text-white font-bold text-xs sm:text-sm shadow-md hover:shadow-lg transition-all duration-200 flex items-center gap-2">
                                <span>Cari Peluang Magang</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>

                            <a href="#verifikasi-dokumen" 
                                class="px-5 py-3 rounded-xl bg-white hover:bg-blue-50/50 text-[#0066CC] font-bold text-xs sm:text-sm border border-[#0066CC] shadow-2xs transition flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#0066CC]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                <span>Verifikasi Surat Tugas</span>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- SISI KANAN: Tripartite Ecosystem Visual Illustration (Canva Page 1) -->
                <div class="lg:col-span-5 relative flex items-center justify-center py-6">
                    <div class="relative w-full max-w-md aspect-square flex items-center justify-center">
                        
                        <!-- Connecting Ring / Arcs (SVG) -->
                        <svg class="absolute inset-0 w-full h-full" viewBox="0 0 400 400" fill="none">
                            <!-- Circular Ring Glow -->
                            <circle cx="200" cy="200" r="130" stroke="#E2E8F0" stroke-width="2" stroke-dasharray="6 6" />
                            
                            <!-- Arc Top to Left -->
                            <path d="M 200 90 Q 140 140 100 240" stroke="#02A4A8" stroke-width="5" stroke-linecap="round"/>
                            <!-- Arc Top to Right -->
                            <path d="M 200 90 Q 260 140 300 240" stroke="#FABF01" stroke-width="5" stroke-linecap="round"/>
                            <!-- Arc Bottom Left to Right -->
                            <path d="M 100 240 Q 200 290 300 240" stroke="#0066CC" stroke-width="5" stroke-linecap="round"/>
                        </svg>

                        <!-- Center Emblem: MAGANGNUSA Mark -->
                        <div class="relative z-20 w-16 h-16 rounded-2xl bg-white p-2.5 shadow-xl border border-slate-200/80 flex items-center justify-center">
                            <img src="{{ asset('images/brand/magangnusa-mark.svg') }}" alt="MAGANGNUSA Emblem" class="w-full h-full object-contain">
                        </div>

                        <!-- 1. Node Top: Mahasiswa -->
                        <div class="absolute top-2 flex flex-col items-center text-center z-20">
                            <div class="w-20 h-20 rounded-full p-1 bg-gradient-to-b from-[#0066CC] to-blue-400 shadow-lg">
                                <div class="w-full h-full rounded-full bg-blue-50 overflow-hidden flex items-center justify-center border-2 border-white">
                                    <!-- Student Vector Avatar -->
                                    <svg class="w-12 h-12 text-[#0066CC]" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2L1 7l11 5 9-4.09V17h2V7L12 2zm0 13c-2.67 0-8 1.34-8 4v3h16v-3c0-2.66-5.33-4-8-4z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-2 bg-white/95 backdrop-blur-xs px-3 py-1 rounded-xl shadow-xs border border-slate-100 max-w-[170px]">
                                <p class="text-xs font-black text-[#0A2540]">Mahasiswa</p>
                                <p class="text-[10px] text-slate-500 leading-tight">Mengembangkan diri melalui pengalaman nyata.</p>
                            </div>
                        </div>

                        <!-- 2. Node Bottom-Left: Perguruan Tinggi -->
                        <div class="absolute bottom-4 left-0 flex flex-col items-center text-center z-20">
                            <div class="w-18 h-18 rounded-full p-1 bg-gradient-to-b from-[#02A4A8] to-teal-400 shadow-lg">
                                <div class="w-full h-full rounded-full bg-teal-50 overflow-hidden flex items-center justify-center border-2 border-white">
                                    <!-- Campus / University Vector Icon -->
                                    <svg class="w-10 h-10 text-[#02A4A8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-2 bg-white/95 backdrop-blur-xs px-3 py-1 rounded-xl shadow-xs border border-slate-100 max-w-[160px]">
                                <p class="text-xs font-black text-[#0A2540]">Perguruan Tinggi</p>
                                <p class="text-[10px] text-slate-500 leading-tight">Menjamin mutu dan relevansi program magang.</p>
                            </div>
                        </div>

                        <!-- 3. Node Bottom-Right: Mitra Industri -->
                        <div class="absolute bottom-4 right-0 flex flex-col items-center text-center z-20">
                            <div class="w-18 h-18 rounded-full p-1 bg-gradient-to-b from-[#FABF01] to-amber-500 shadow-lg">
                                <div class="w-full h-full rounded-full bg-amber-50 overflow-hidden flex items-center justify-center border-2 border-white">
                                    <!-- Modern Skyscraper Vector Icon -->
                                    <svg class="w-10 h-10 text-[#D97706]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-2 bg-white/95 backdrop-blur-xs px-3 py-1 rounded-xl shadow-xs border border-slate-100 max-w-[160px]">
                                <p class="text-xs font-black text-[#0A2540]">Mitra Industri</p>
                                <p class="text-[10px] text-slate-500 leading-tight">Mendapat talenta terverifikasi dan berkualitas.</p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 2. STATS COUNTER FLOATING BAR (CANVA PAGE 1: 3 METRIC PILLS) -->
    <section class="relative -mt-6 z-20 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 shadow-md p-6 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 divide-y md:divide-y-0 md:divide-x divide-slate-100">
                
                <!-- Stat 1: Perguruan Tinggi (Teal) -->
                <div class="flex items-center gap-4 pt-4 md:pt-0">
                    <div class="w-14 h-14 rounded-full bg-[#02A4A8] text-white flex items-center justify-center shrink-0 shadow-sm">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl sm:text-3xl font-black text-[#0A2540] tracking-tight">1.200+</p>
                        <p class="text-xs font-bold text-slate-800">Perguruan Tinggi</p>
                        <p class="text-2xs text-slate-500">Bergabung &amp; terpercaya</p>
                    </div>
                </div>

                <!-- Stat 2: Mitra Industri (Gold/Amber) -->
                <div class="flex items-center gap-4 pt-4 md:pt-0 md:pl-8">
                    <div class="w-14 h-14 rounded-full bg-[#FABF01] text-[#0A2540] flex items-center justify-center shrink-0 shadow-sm">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl sm:text-3xl font-black text-[#0A2540] tracking-tight">8.500+</p>
                        <p class="text-xs font-bold text-slate-800">Mitra Industri</p>
                        <p class="text-2xs text-slate-500">Terverifikasi nasional</p>
                    </div>
                </div>

                <!-- Stat 3: Mahasiswa (Blue) -->
                <div class="flex items-center gap-4 pt-4 md:pt-0 md:pl-8">
                    <div class="w-14 h-14 rounded-full bg-[#0066CC] text-white flex items-center justify-center shrink-0 shadow-sm">
                        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L1 7l11 5 9-4.09V17h2V7L12 2zm0 13c-2.67 0-8 1.34-8 4v3h16v-3c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl sm:text-3xl font-black text-[#0A2540] tracking-tight">250.000+</p>
                        <p class="text-xs font-bold text-slate-800">Mahasiswa</p>
                        <p class="text-2xs text-slate-500">Telah terhubung</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 2.5 SHOWCASE SINERGI LINTAS JURUSAN & INDUSTRI (CANVA BRAND SQUIRCLES) -->
    <section id="mitra" class="py-14 sm:py-16 bg-white border-b border-slate-200 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 max-w-2xl mx-auto">
                <span class="text-3xs uppercase font-extrabold tracking-widest text-[#02A4A8] bg-teal-50 px-3.5 py-1 rounded-full border border-teal-200 inline-block mb-2">
                    SINERGI NASIONAL INDUSTRI &amp; RUMPUN JURUSAN AKADEMIK
                </span>
                <h3 class="text-xl sm:text-2xl font-black text-[#0A2540] tracking-tight">
                    Standar Terbuka Lintas Jurusan Komputasi &amp; Industri di Seluruh Indonesia
                </h3>
                <p class="text-xs sm:text-sm text-slate-500 mt-2">
                    Menghubungkan kurikulum perguruan tinggi dengan kompetensi industri nyata melalui sinkronisasi capaian pembelajaran (CPL) terukur dan kepastian konversi 20 SKS.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 items-stretch">
                <!-- Sinergi 1: Rumpun Jurusan Informatika -->
                <div class="p-5 rounded-2xl sm:rounded-3xl border border-slate-200/90 bg-white hover:border-[#0A2540] hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-4">
                    <div class="w-13 h-13 rounded-2xl bg-[#0A2540] text-white font-mono font-black text-sm flex items-center justify-center shrink-0 shadow-xs">
                        &lt;/&gt;
                    </div>
                    <div class="min-w-0">
                        <span class="text-xs font-black text-[#0A2540] block truncate">Rumpun Informatika</span>
                        <span class="text-2xs text-slate-500 font-medium block truncate mt-0.5">Teknik Informatika &amp; STI</span>
                        <span class="inline-block mt-1 text-[10px] font-bold text-[#0066CC] bg-blue-50 px-2 py-0.5 rounded-md">Software Engineering</span>
                    </div>
                </div>

                <!-- Sinergi 2: Rumpun Jurusan Sistem Informasi -->
                <div class="p-5 rounded-2xl sm:rounded-3xl border border-slate-200/90 bg-white hover:border-[#02A4A8] hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-4">
                    <div class="w-13 h-13 rounded-2xl bg-[#02A4A8] text-white font-mono font-black text-sm flex items-center justify-center shrink-0 shadow-xs">
                        SI
                    </div>
                    <div class="min-w-0">
                        <span class="text-xs font-black text-[#0A2540] block truncate">Sistem Informasi</span>
                        <span class="text-2xs text-slate-500 font-medium block truncate mt-0.5">Proses Bisnis &amp; Data</span>
                        <span class="inline-block mt-1 text-[10px] font-bold text-[#02A4A8] bg-teal-50 px-2 py-0.5 rounded-md">Data &amp; Product Mgt</span>
                    </div>
                </div>

                <!-- Sinergi 3: Mitra Industri Terverifikasi -->
                <div class="p-5 rounded-2xl sm:rounded-3xl border border-slate-200/90 bg-white hover:border-[#0066CC] hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-4">
                    <div class="w-13 h-13 rounded-2xl bg-[#0066CC] text-white font-black text-sm flex items-center justify-center shrink-0 shadow-xs">
                        IND
                    </div>
                    <div class="min-w-0">
                        <span class="text-xs font-black text-[#0A2540] block truncate">Mitra Industri Terverifikasi</span>
                        <span class="text-2xs text-emerald-700 font-bold block truncate mt-0.5">✓ Software, Cloud &amp; AI</span>
                        <span class="inline-block mt-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">8.500+ Perusahaan</span>
                    </div>
                </div>

                <!-- Sinergi 4: Standar Nasional MBKM -->
                <div class="p-5 rounded-2xl sm:rounded-3xl border border-slate-200/90 bg-white hover:border-[#FABF01] hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-4">
                    <div class="w-13 h-13 rounded-2xl bg-[#FABF01] text-[#0A2540] font-black text-xs flex items-center justify-center shrink-0 shadow-xs">
                        MBKM
                    </div>
                    <div class="min-w-0">
                        <span class="text-xs font-black text-[#0A2540] block truncate">Merdeka Belajar (MBKM)</span>
                        <span class="text-2xs text-slate-500 font-medium block truncate mt-0.5">Ekuivalensi 20 SKS Sah</span>
                        <span class="inline-block mt-1 text-[10px] font-bold text-amber-800 bg-amber-50 px-2 py-0.5 rounded-md">Transkrip Otomatis</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. SECTION "PELUANG MAGANG TERPILIH" (CANVA PAGE 1: 4-CARD HORIZONTAL GRID) -->
    <section class="py-16 sm:py-20 bg-slate-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#0A2540] tracking-tight">
                        Peluang Magang Terpilih
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Posisi magang industri terverifikasi siap lamar dengan kepastian kurikulum 20 SKS.
                    </p>
                </div>

                <a href="{{ route('peluang.index') }}" 
                    class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#0066CC] hover:text-blue-800 transition">
                    <span>Lihat semua peluang</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>

            <!-- 4-Card Grid matching Canva Page 1 exactly -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                
                @php
                    // Fallback visual mockups from Canva design to augment DB opportunities
                    $canvaMockups = [
                        [
                            'logo_bg' => 'bg-[#00529C]',
                            'logo_text' => 'BCA',
                            'title' => 'Digital Banking Intern',
                            'company' => 'PT Bank Central Asia Tbk',
                            'mode' => 'Hybrid',
                            'mode_icon' => 'laptop',
                            'city' => 'Jakarta',
                            'quota' => '10 Kuota',
                            'deadline' => '31 Mei 2025',
                            'verified' => true,
                        ],
                        [
                            'logo_bg' => 'bg-[#EE2E24]',
                            'logo_text' => 'TELKOM',
                            'title' => 'Network Operations Intern',
                            'company' => 'PT Telkom Indonesia (Persero) Tbk',
                            'mode' => 'Work From Office',
                            'mode_icon' => 'building',
                            'city' => 'Bandung',
                            'quota' => '15 Kuota',
                            'deadline' => '28 Mei 2025',
                            'verified' => true,
                        ],
                        [
                            'logo_bg' => 'bg-[#118EEA]',
                            'logo_text' => 'DANA',
                            'title' => 'Product Analyst Intern',
                            'company' => 'PT Espay Debit Indonesia Koe',
                            'mode' => 'Hybrid',
                            'mode_icon' => 'laptop',
                            'city' => 'Jakarta',
                            'quota' => '8 Kuota',
                            'deadline' => '25 Mei 2025',
                            'verified' => true,
                        ],
                        [
                            'logo_bg' => 'bg-[#00880C]',
                            'logo_text' => 'GOJEK',
                            'title' => 'Marketing Strategy Intern',
                            'company' => 'PT Gojek Tokopedia Tbk',
                            'mode' => 'Work From Office',
                            'mode_icon' => 'building',
                            'city' => 'Jakarta',
                            'quota' => '12 Kuota',
                            'deadline' => '30 Mei 2025',
                            'verified' => true,
                        ],
                    ];
                @endphp

                @foreach ($featuredOpportunities as $idx => $opp)
                    <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between space-y-4">
                        <div class="space-y-3">
                            <!-- Top: Brand Avatar & Terverifikasi Badge -->
                            <div class="flex items-center justify-between gap-2">
                                <div class="w-12 h-12 rounded-xl {{ $idx % 2 === 0 ? 'bg-[#00529C]' : 'bg-[#118EEA]' }} text-white font-black text-xs flex items-center justify-center shrink-0 shadow-2xs">
                                    {{ strtoupper(substr($opp->company->name, 0, 3)) }}
                                </div>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-3xs font-extrabold bg-[#E0F2FE] text-[#0284C7] border border-sky-100">
                                    <svg class="w-3 h-3 text-[#0284C7]" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Terverifikasi</span>
                                </span>
                            </div>

                            <!-- Title & Company -->
                            <div>
                                <h3 class="text-sm font-bold text-[#0A2540] leading-snug line-clamp-1 hover:text-[#0066CC] transition">
                                    <a href="{{ route('peluang.show', $opp->id) }}">
                                        {{ $opp->title }}
                                    </a>
                                </h3>
                                <p class="text-xs text-slate-500 truncate mt-0.5" title="{{ $opp->company->name }}">
                                    {{ $opp->company->name }}
                                </p>
                            </div>

                            <!-- Metadata Row (Canva: Mode | City | Quota) -->
                            <div class="flex flex-wrap items-center gap-3 text-3xs text-slate-600 font-medium pt-1 border-t border-slate-100">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span>{{ $opp->work_mode_label }}</span>
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span>{{ $opp->location }}</span>
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <span>{{ $opp->quota }} Kuota</span>
                                </span>
                            </div>
                        </div>

                        <!-- Card Footer: Deadline -->
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-3xs text-slate-500">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Batas akhir: {{ $opp->application_deadline->format('d M Y') }}</span>
                            </span>
                            <a href="{{ route('peluang.show', $opp->id) }}" class="text-[#0066CC] font-bold hover:underline">
                                Rincian &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach

                {{-- If fewer than 4 in DB, render realistic fallback cards from Canva mockup --}}
                @for ($i = count($featuredOpportunities); $i < 4; $i++)
                    @php $card = $canvaMockups[$i]; @endphp
                    <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between space-y-4">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="w-12 h-12 rounded-xl {{ $card['logo_bg'] }} text-white font-black text-xs flex items-center justify-center shrink-0 shadow-2xs">
                                    {{ $card['logo_text'] }}
                                </div>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-3xs font-extrabold bg-[#E0F2FE] text-[#0284C7] border border-sky-100">
                                    <svg class="w-3 h-3 text-[#0284C7]" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Terverifikasi</span>
                                </span>
                            </div>

                            <div>
                                <h3 class="text-sm font-bold text-[#0A2540] leading-snug line-clamp-1 hover:text-[#0066CC] transition">
                                    <a href="{{ route('peluang.index') }}">
                                        {{ $card['title'] }}
                                    </a>
                                </h3>
                                <p class="text-xs text-slate-500 truncate mt-0.5">
                                    {{ $card['company'] }}
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-3 text-3xs text-slate-600 font-medium pt-1 border-t border-slate-100">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span>{{ $card['mode'] }}</span>
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    <span>{{ $card['city'] }}</span>
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span>{{ $card['quota'] }}</span>
                                </span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-3xs text-slate-500">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Batas akhir: {{ $card['deadline'] }}</span>
                            </span>
                            <a href="{{ route('peluang.index') }}" class="text-[#0066CC] font-bold hover:underline">
                                Rincian &rarr;
                            </a>
                        </div>
                    </div>
                @endfor

            </div>

        </div>
    </section>

    <!-- 4. EMPAT PILAR TATA KELOLA CLOSED-LOOP MBKM (CANVA / GOVERNANCE) -->
    <section id="tata-kelola" class="py-16 sm:py-20 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-2">
                <span class="text-3xs uppercase font-extrabold tracking-widest text-[#0066CC] bg-blue-50 px-3.5 py-1.5 rounded-full border border-blue-200/60 inline-block">
                    SISTEM PENJAMINAN MUTU NASIONAL
                </span>
                <h2 class="text-2xl sm:text-4xl font-black text-[#0A2540] tracking-tight mt-2">
                    Empat Pilar Tata Kelola Magang Berkelanjutan
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-2xl mx-auto">
                    Menghilangkan ketidakpastian birokrasi kampus dan risiko penolakan konversi SKS di akhir semester melalui mekanisme closed-loop berbasis Jurusan yang terintegrasi.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Pilar 1 -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-[#0066CC] hover:shadow-md transition-all duration-300 flex flex-col justify-between space-y-5">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-[#0A2540] text-white font-black flex items-center justify-center text-sm shadow-sm">
                            01
                        </div>
                        <h3 class="text-sm font-bold text-[#0A2540]">Eligibility Lens Deterministik</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Pengecekan kecocokan syarat akademik (Semester &ge; 5, SKS Lulus &ge; 90, IPK &ge; 3.00) sesuai aturan Jurusan secara transparan sebelum mahasiswa mengajukan lamaran ke industri.
                        </p>
                    </div>
                    <span class="text-4xs font-mono font-bold text-[#0066CC] uppercase tracking-wider block">Audit Syarat Objektif</span>
                </div>

                <!-- Pilar 2 -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-[#0066CC] hover:shadow-md transition-all duration-300 flex flex-col justify-between space-y-5">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-[#0066CC] text-white font-black flex items-center justify-center text-sm shadow-sm">
                            02
                        </div>
                        <h3 class="text-sm font-bold text-[#0A2540]">Seleksi Langsung HR Mitra</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Mitra industri menerima pelamar sesuai Jurusan sasaran, menjadwalkan wawancara teknis, dan mengonfirmasi penerimaan mahasiswa dalam kuota maksimal 3 lamaran aktif.
                        </p>
                    </div>
                    <span class="text-4xs font-mono font-bold text-[#0066CC] uppercase tracking-wider block">Jalur Rekrutmen Sah</span>
                </div>

                <!-- Pilar 3 -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-[#0066CC] hover:shadow-md transition-all duration-300 flex flex-col justify-between space-y-5">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-[#FABF01] text-[#0A2540] font-black flex items-center justify-center text-sm shadow-sm">
                            03
                        </div>
                        <h3 class="text-sm font-bold text-[#0A2540]">Gemini AI Smart Scheduler</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Penerimaan mahasiswa memicu audit AI yang merumuskan 24 minggu (5 fase milestone) setara 960 jam kerja diselaraskan dengan capaian pembelajaran Jurusan.
                        </p>
                    </div>
                    <span class="text-4xs font-mono font-bold text-amber-800 uppercase tracking-wider block">Kurikulum 20 SKS Presisi</span>
                </div>

                <!-- Pilar 4 -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-[#0066CC] hover:shadow-md transition-all duration-300 flex flex-col justify-between space-y-5">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-xl bg-[#02A4A8] text-white font-black flex items-center justify-center text-sm shadow-sm">
                            04
                        </div>
                        <h3 class="text-sm font-bold text-[#0A2540]">E-Signature & Surat Tugas Sah</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Dosen Pembimbing dari Jurusan mahasiswa meninjau dan mengesahkan via magic link, menerbitkan Surat Tugas resmi ber-barcode verifikasi publik yang sah demi hukum.
                        </p>
                    </div>
                    <span class="text-4xs font-mono font-bold text-[#02A4A8] uppercase tracking-wider block">Kepastian Hukum MBKM</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. WIDGET PUBLIK VERIFIKASI KEABSAHAN DOKUMEN (DUAL-MODE 2-IN-1: SURAT TUGAS & TRANSKRIP 20 SKS) -->
    <section id="verifikasi-dokumen" class="py-16 sm:py-20 bg-gradient-to-br from-[#0A2540] via-slate-900 to-[#0A2540] text-white relative overflow-hidden"
             x-data="{ tab: 'surat', letterQuery: '{{ $sampleVerifiedLetter?->official_letter_number ?? 'No. 342/IT1.C01/PP/2026' }}', transcriptQuery: '{{ $sampleVerifiedTranscript?->official_transcript_number ?? 'TR-ITB/MBKM/2026/0001' }}' }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-6">
            
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-3xs font-extrabold bg-blue-500/20 text-blue-300 border border-blue-400/30">
                <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
                <span>Portal Verifikasi Publik UU ITE &amp; Lembaga Akademik</span>
            </div>

            <h2 class="text-2xl sm:text-4xl font-black tracking-tight text-white">
                Pojok Verifikasi Keaslian Dokumen MBKM
            </h2>

            <p class="text-xs sm:text-sm text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Mitra industri, KPP fiskal, dinas ketenagakerjaan, dan dewan juri dapat memverifikasi keabsahan Surat Tugas resmi maupun Transkrip Nilai 20 SKS secara langsung melalui pangkalan data terintegrasi MAGANGNUSA tanpa login.
            </p>

            <!-- Dual-Mode Tabs Switcher (Alpine.js) -->
            <div class="inline-flex p-1.5 rounded-2xl bg-white/10 border border-white/20 backdrop-blur-md shadow-inner gap-2 max-w-md mx-auto">
                <button type="button" 
                        @click="tab = 'surat'"
                        :class="tab === 'surat' ? 'bg-[#0066CC] text-white shadow-md font-extrabold' : 'text-slate-300 hover:text-white font-medium'"
                        class="px-5 py-2.5 rounded-xl text-xs transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Surat Tugas (Gate 03)</span>
                </button>
                <button type="button" 
                        @click="tab = 'transkrip'"
                        :class="tab === 'transkrip' ? 'bg-[#0066CC] text-white shadow-md font-extrabold' : 'text-slate-300 hover:text-white font-medium'"
                        class="px-5 py-2.5 rounded-xl text-xs transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                    <span>Transkrip 20 SKS (Gate 05)</span>
                </button>
            </div>

            <!-- Panel 1: Verifikasi Surat Tugas Magang -->
            <div x-show="tab === 'surat'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-98" class="space-y-4">
                <form action="{{ route('surat.lookup') }}" method="POST" class="max-w-xl mx-auto">
                    @csrf
                    <div class="flex flex-col sm:flex-row gap-2 bg-white/10 p-2 rounded-2xl border border-white/20 backdrop-blur-md shadow-lg">
                        <input type="text" name="token_or_number" x-model="letterQuery" required
                            placeholder="Masukkan Nomor Surat Tugas, Token, atau Segel SHA-256..."
                            class="flex-1 px-4 py-3 rounded-xl bg-white text-slate-900 text-xs font-mono placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0066CC]">
                        <button type="submit" 
                            class="px-5 py-3 rounded-xl bg-[#0066CC] hover:bg-blue-600 text-white font-bold text-xs transition shrink-0 flex items-center justify-center gap-1.5 shadow-md">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Periksa Surat Tugas &rarr;</span>
                        </button>
                    </div>
                </form>

                <!-- Tombol 1-Click Auto-Fill Demo untuk Pengujian Juri -->
                <div class="flex flex-wrap items-center justify-center gap-2 pt-1 text-3xs">
                    <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Uji Sampel 1-Klik:</span>
                    <button type="button" 
                            @click="letterQuery = 'No. 342/IT1.C01/PP/2026'"
                            class="px-3 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-blue-200 font-mono border border-white/20 transition">
                        ⚡ Surat ITB: No. 342/IT1.C01/PP/2026
                    </button>
                    <button type="button" 
                            @click="letterQuery = 'itb-letter-sample-token-2026'"
                            class="px-3 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-emerald-300 font-mono border border-white/20 transition">
                        ⚡ Token Kriptografis ITB
                    </button>
                </div>
            </div>

            <!-- Panel 2: Verifikasi Transkrip MBKM 20 SKS -->
            <div x-show="tab === 'transkrip'" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-98" class="space-y-4">
                <form action="{{ route('transkrip.lookup') }}" method="POST" class="max-w-xl mx-auto">
                    @csrf
                    <div class="flex flex-col sm:flex-row gap-2 bg-white/10 p-2 rounded-2xl border border-white/20 backdrop-blur-md shadow-lg">
                        <input type="text" name="transcript_number_or_hash" x-model="transcriptQuery" required
                            placeholder="Masukkan Nomor Transkrip Resmi (TR-...) atau Segel SHA-256..."
                            class="flex-1 px-4 py-3 rounded-xl bg-white text-slate-900 text-xs font-mono placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#0066CC]">
                        <button type="submit" 
                            class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition shrink-0 flex items-center justify-center gap-1.5 shadow-md">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Periksa Transkrip 20 SKS &rarr;</span>
                        </button>
                    </div>
                </form>

                <!-- Tombol 1-Click Auto-Fill Demo untuk Pengujian Juri -->
                <div class="flex flex-wrap items-center justify-center gap-2 pt-1 text-3xs">
                    <span class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Uji Sampel 1-Klik:</span>
                    <button type="button" 
                            @click="transcriptQuery = 'TR-ITB/MBKM/2026/0001'"
                            class="px-3 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-emerald-300 font-mono border border-white/20 transition">
                        ⚡ Transkrip ITB: TR-ITB/MBKM/2026/0001
                    </button>
                    @if ($sampleVerifiedTranscript?->transcript_seal_sha256)
                        <button type="button" 
                                @click="transcriptQuery = '{{ $sampleVerifiedTranscript->transcript_seal_sha256 }}'"
                                class="px-3 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-cyan-300 font-mono border border-white/20 transition truncate max-w-xs"
                                title="{{ $sampleVerifiedTranscript->transcript_seal_sha256 }}">
                            ⚡ Segel SHA-256: {{ substr($sampleVerifiedTranscript->transcript_seal_sha256, 0, 16) }}...
                        </button>
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-center gap-4 text-4xs text-slate-400 font-mono">
                <span>✓ Integritas Kriptografis UU ITE &amp; PP 71</span>
                <span>•</span>
                <span>✓ Standar 20 SKS Permendikbud No. 3/2020</span>
                <span>•</span>
                <span>✓ Kepatuhan PMK 128/2019</span>
            </div>

        </div>
    </section>

    <!-- 6. PRINSIP TRANSPARANSI STATUS -->
    <section class="py-16 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden bg-slate-900 text-white rounded-3xl p-8 sm:p-12 shadow-xl space-y-6">
                <div class="relative z-10 max-w-3xl space-y-2">
                    <span class="text-4xs uppercase font-extrabold tracking-widest text-amber-400 bg-white/10 px-3 py-1 rounded-full border border-white/15">Prinsip Transparansi MVP</span>
                    <h2 class="text-xl sm:text-2xl font-black mt-2">Makna Status Terverifikasi di MAGANGNUSA</h2>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        Kami tidak menggabungkan status menjadi satu label general. Seluruh status dipisahkan secara tegas agar mahasiswa dan instansi mendapatkan informasi yang akurat dan dapat dipertanggungjawabkan:
                    </p>
                </div>

                <div class="relative z-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                    <div class="bg-white/10 p-5 rounded-2xl border border-white/15 hover:bg-white/15 transition">
                        <p class="font-extrabold text-[#02A4A8] mb-1">1. Status Kerja Sama</p>
                        <p class="text-slate-300 text-2xs leading-relaxed">Terverifikasi Kampus • Mandiri / Belum Diketahui • Kedaluwarsa</p>
                    </div>

                    <div class="bg-white/10 p-5 rounded-2xl border border-white/15 hover:bg-white/15 transition">
                        <p class="font-extrabold text-blue-300 mb-1">2. Status Peluang</p>
                        <p class="text-slate-300 text-2xs leading-relaxed">Aktif Terverifikasi • Ditutup • Dalam Peninjauan Kuota</p>
                    </div>

                    <div class="bg-white/10 p-5 rounded-2xl border border-white/15 hover:bg-white/15 transition">
                        <p class="font-extrabold text-amber-300 mb-1">3. Aturan Akademik</p>
                        <p class="text-slate-300 text-2xs leading-relaxed">Disahkan Jurusan • Draf Rekomendasi AI • Perlu Konfirmasi</p>
                    </div>

                    <div class="bg-white/10 p-5 rounded-2xl border border-white/15 hover:bg-white/15 transition">
                        <p class="font-extrabold text-emerald-300 mb-1">4. Hasil Evaluasi Mandiri</p>
                        <p class="text-slate-300 text-2xs leading-relaxed">Memenuhi Syarat • Tidak Memenuhi • Perlu Bimbingan Dosen</p>
                    </div>
                </div>

                <div class="relative z-10 pt-4 border-t border-white/15 text-3xs text-slate-400 leading-relaxed">
                    <strong class="text-slate-200">Batasan Hukum &amp; Akademik:</strong>
                    Status "Memenuhi" pada sistem berarti mahasiswa cocok dengan aturan Jurusan yang tercatat pada versi regulasi saat evaluasi dijalankan. Hal ini bukan jaminan izin sepihak tanpa konfirmasi resmi pimpinan akademik kampus atau jaminan otomatis diterima perusahaan.
                </div>
            </div>
        </div>
    </section>

</x-app-layout>