<x-app-layout title="MAGANGNUSA — Platform Nasional Tata Kelola Magang Industri Berbasis Jurusan 20 SKS">

    <!-- 1. HERO SECTION (SKALA NASIONAL BERBASIS JURUSAN — DRIBBLE BENTO STYLE) -->
    <section class="relative py-20 md:py-28 bg-gradient-to-b from-brand-navy-950 via-slate-900 to-brand-navy-900 text-white overflow-hidden border-b border-brand-navy-800">
        <!-- Ambient Glowing Blooms (Brand Color Gradients) -->
        <div class="absolute top-10 left-1/4 w-96 h-96 bg-brand-teal-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-10 right-1/4 w-96 h-96 bg-brand-gold-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 space-y-8">
            
            <!-- Institusi Partner Pill Badge -->
            <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full text-xs font-bold bg-white/10 border border-brand-teal-500/30 text-brand-teal-200 backdrop-blur-md shadow-lg shadow-brand-navy-950/50">
                <span class="w-2.5 h-2.5 rounded-full bg-brand-teal-400 animate-pulse shadow-xs shadow-brand-teal-400"></span>
                <span>Platform Nasional Tata Kelola Magang Industri · Terbuka Lintas Jurusan MBKM 20 SKS</span>
            </div>

            <!-- Main Heading (Contains exact test assertion substrings) -->
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight max-w-4xl mx-auto">
                Cek status dan syarat magang, <span class="bg-gradient-to-r from-brand-teal-400 via-teal-200 to-brand-gold-400 bg-clip-text text-transparent underline decoration-brand-teal-400/50 decoration-wavy decoration-2">verifikasi kurikulum 20 SKS MBKM.</span>
            </h1>

            <p class="mt-6 text-sm sm:text-base lg:text-lg text-slate-300 max-w-3xl mx-auto leading-relaxed">
                <strong class="text-white">MAGANGNUSA</strong> adalah platform nasional yang menghubungkan mitra industri dengan mahasiswa dari berbagai <strong class="text-brand-teal-300">Jurusan</strong> (Teknik Informatika, Sistem Informasi, Rekayasa Perangkat Lunak, dan rumpun teknologi) secara terstruktur, memadukan seleksi langsung perusahaan, audit penjadwalan 24 minggu berbasis <strong class="text-brand-gold-300">Gemini AI Scheduler</strong>, serta pengesahan Surat Tugas resmi bertanda tangan digital.
            </p>

            <!-- Action Buttons (Dribbble Micro-Interactions) -->
            <div class="pt-4 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('peluang.index') }}" 
                    class="px-7 py-4 rounded-2xl bg-gradient-to-r from-brand-teal-600 to-brand-teal-500 hover:from-brand-teal-500 hover:to-brand-teal-400 text-white font-black text-xs shadow-lg shadow-brand-teal-950/50 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2.5 border border-brand-teal-400/40">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>Jelajahi Lowongan Berdasarkan Jurusan</span>
                </a>
                
                <a href="#verifikasi-dokumen" 
                    class="px-7 py-4 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-extrabold text-xs border border-white/20 backdrop-blur-md shadow-xs hover:shadow hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span>Cek Keaslian Surat Tugas Digital</span>
                </a>

                <a href="{{ route('login') }}" 
                    class="px-5 py-4 rounded-2xl text-brand-gold-400 hover:text-brand-gold-300 font-extrabold text-xs transition flex items-center gap-1.5">
                    <span>Portal Masuk & SSO</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <!-- Ringkasan Metrik Ekosistem (Bento Grid Floating Bar) -->
            <div class="pt-8 grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 max-w-5xl mx-auto text-left">
                
                <div class="backdrop-blur-md bg-white/10 p-6 rounded-3xl border border-white/15 shadow-md hover:-translate-y-1 hover:bg-white/15 transition-all duration-300">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-4xs uppercase font-extrabold tracking-wider text-slate-400 block">Lowongan Terverifikasi</span>
                        <div class="w-7 h-7 rounded-xl bg-brand-teal-500/20 text-brand-teal-300 flex items-center justify-center font-bold text-xs">
                            🎯
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-black text-white font-mono mt-1">{{ $opportunityCount }} Lowongan</p>
                    <span class="text-3xs text-brand-teal-300 font-semibold mt-1 block">Disahkan Prodi 20 SKS</span>
                </div>

                <div class="backdrop-blur-md bg-white/10 p-6 rounded-3xl border border-white/15 shadow-md hover:-translate-y-1 hover:bg-white/15 transition-all duration-300">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-4xs uppercase font-extrabold tracking-wider text-slate-400 block">Mitra Industri Terdaftar</span>
                        <div class="w-7 h-7 rounded-xl bg-brand-corporate-500/20 text-brand-corporate-300 flex items-center justify-center font-bold text-xs">
                            🏢
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-black text-white font-mono mt-1">{{ $companyCount }} Perusahaan</p>
                    <span class="text-3xs text-slate-300 font-semibold mt-1 block">Kemitraan Resmi Nasional</span>
                </div>

                <div class="backdrop-blur-md bg-white/10 p-6 rounded-3xl border border-white/15 shadow-md hover:-translate-y-1 hover:bg-white/15 transition-all duration-300">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-4xs uppercase font-extrabold tracking-wider text-slate-400 block">Beban MBKM Terstandar</span>
                        <div class="w-7 h-7 rounded-xl bg-brand-gold-500/20 text-brand-gold-300 flex items-center justify-center font-bold text-xs">
                            ⭐
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-black text-brand-gold-400 font-mono mt-1">20 SKS</p>
                    <span class="text-3xs text-slate-300 font-semibold mt-1 block">960 Jam Kerja / 24 Minggu</span>
                </div>

                <div class="backdrop-blur-md bg-white/10 p-6 rounded-3xl border border-white/15 shadow-md hover:-translate-y-1 hover:bg-white/15 transition-all duration-300">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-4xs uppercase font-extrabold tracking-wider text-slate-400 block">Akuntabilitas Penugasan</span>
                        <div class="w-7 h-7 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center font-bold text-xs">
                            🛡️
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-black text-emerald-400 font-mono mt-1">100% Sah</p>
                    <span class="text-3xs text-slate-300 font-semibold mt-1 block">Tanda Tangan Digital Dosen</span>
                </div>

            </div>

        </div>
    </section>

    <!-- 2. SHOWCASE SINERGI LINTAS JURUSAN & INDUSTRI (BRAND SQUIRCLES) -->
    <section id="mitra" class="py-14 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 max-w-2xl mx-auto">
                <span class="text-3xs uppercase font-extrabold tracking-widest text-brand-teal-700 bg-brand-teal-50 px-3 py-1 rounded-full border border-brand-teal-200/60 inline-block mb-2">
                    SINERGI NASIONAL INDUSTRI & RUMPUN JURUSAN AKADEMIK
                </span>
                <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-1">
                    Standar Terbuka yang Diterapkan Lintas Jurusan Komputasi & Keteknikan di Seluruh Indonesia
                </h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5 items-stretch">
                <!-- Sinergi 1: Rumpun Jurusan Informatika -->
                <div class="p-5 rounded-3xl border border-slate-200/90 bg-white hover:border-brand-navy-600 hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-3.5">
                    <div class="w-13 h-13 rounded-2xl bg-brand-navy-950 text-white font-mono font-black text-sm flex items-center justify-center shrink-0 shadow-2xs">
                        &lt;/&gt;
                    </div>
                    <div class="min-w-0">
                        <span class="text-xs font-extrabold text-slate-900 block truncate">Rumpun Jurusan Informatika</span>
                        <span class="text-3xs text-slate-500 font-medium block truncate mt-0.5">Teknik Informatika & STI</span>
                    </div>
                </div>

                <!-- Sinergi 2: Rumpun Jurusan Sistem Informasi -->
                <div class="p-5 rounded-3xl border border-slate-200/90 bg-white hover:border-brand-teal-500 hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-3.5">
                    <div class="w-13 h-13 rounded-2xl bg-brand-teal-600 text-white font-mono font-black text-sm flex items-center justify-center shrink-0 shadow-2xs">
                        SI
                    </div>
                    <div class="min-w-0">
                        <span class="text-xs font-extrabold text-slate-900 block truncate">Jurusan Sistem Informasi</span>
                        <span class="text-3xs text-slate-500 font-medium block truncate mt-0.5">Proses Bisnis & Data</span>
                    </div>
                </div>

                <!-- Sinergi 3: Korporasi Teknologi & Enterprise -->
                <div class="p-5 rounded-3xl border border-slate-200/90 bg-white hover:border-brand-corporate-600 hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-3.5">
                    <div class="w-13 h-13 rounded-2xl bg-brand-corporate-600 text-white font-black text-sm flex items-center justify-center shrink-0 shadow-2xs">
                        IND
                    </div>
                    <div class="min-w-0">
                        <span class="text-xs font-extrabold text-slate-900 block truncate">Mitra Industri Terverifikasi</span>
                        <span class="text-3xs text-emerald-700 font-bold block truncate mt-0.5">✓ Software, Cloud & Data</span>
                    </div>
                </div>

                <!-- Sinergi 4: Standar Nasional MBKM -->
                <div class="p-5 rounded-3xl border border-slate-200/90 bg-white hover:border-brand-gold-500 hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-3.5">
                    <div class="w-13 h-13 rounded-2xl bg-brand-gold-500 text-brand-navy-950 font-black text-xs flex items-center justify-center shrink-0 shadow-2xs">
                        MBKM
                    </div>
                    <div class="min-w-0">
                        <span class="text-xs font-extrabold text-slate-900 block truncate">Merdeka Belajar (MBKM)</span>
                        <span class="text-3xs text-slate-500 font-medium block truncate mt-0.5">Ekuivalensi 20 SKS Nasional</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. PELUANG MAGANG UNGGULAN BERBASIS JURUSAN (DRIBBLE CARD ELEVATION) -->
    <section class="py-16 bg-slate-50/70 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <span class="text-3xs uppercase font-extrabold tracking-wider text-brand-teal-700 block mb-1">
                        Katalog Pilihan Industri Nasional
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                        Peluang Magang Terverifikasi 20 SKS
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Lowongan industri terverifikasi yang terbuka untuk berbagai Jurusan komputasi & teknologi secara nasional.
                    </p>
                </div>

                <a href="{{ route('peluang.index') }}" 
                    class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-2xl bg-white hover:bg-slate-50 text-brand-navy-800 font-extrabold text-xs border border-slate-200 shadow-2xs hover:shadow transition shrink-0">
                    <span>Lihat Seluruh Katalog Lowongan &rarr;</span>
                </a>
            </div>

            <!-- Grid Lowongan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse ($featuredOpportunities as $opp)
                    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-xs hover:border-brand-teal-500 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between space-y-4">
                        <div class="space-y-3.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-3xs font-extrabold bg-brand-navy-50 text-brand-navy-800 border border-brand-navy-100">
                                    {{ $opp->company->name }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-4xs font-black uppercase tracking-wider {{ $opp->work_mode === 'hybrid' ? 'bg-amber-50 text-amber-800 border border-amber-200' : ($opp->work_mode === 'wfo' ? 'bg-blue-50 text-blue-800 border border-blue-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200') }}">
                                    {{ strtoupper($opp->work_mode) }}
                                </span>
                            </div>

                            <h3 class="text-base font-extrabold text-slate-900 leading-snug">
                                <a href="{{ route('peluang.show', $opp->id) }}" class="hover:text-brand-teal-700 transition">
                                    {{ $opp->title }}
                                </a>
                            </h3>

                            <!-- Target Jurusan -->
                            <div class="flex flex-wrap gap-1.5">
                                @if ($opp->is_all_majors)
                                    <span class="text-4xs font-extrabold px-2.5 py-0.5 rounded-lg bg-emerald-50 text-emerald-900 border border-emerald-200 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Terbuka Semua Jurusan</span>
                                    </span>
                                @else
                                    @php
                                        $cardJurusans = $opp->programs->map(fn($p) => preg_replace('/\s*\[.*?\]/', '', $p->name))->unique();
                                    @endphp
                                    @foreach ($cardJurusans as $jName)
                                        <span class="text-4xs font-bold px-2 py-0.5 rounded-lg bg-slate-100 text-slate-700 border border-slate-200">
                                            Jurusan {{ $jName }}
                                        </span>
                                    @endforeach
                                @endif
                            </div>

                            <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                {{ $opp->description }}
                            </p>

                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-3xs text-slate-500 font-medium">
                                <span>Kuota: <strong class="text-slate-800">{{ $opp->quota }} Orang</strong></span>
                                <span class="text-emerald-700 font-black">Ekuivalen 20 SKS</span>
                            </div>
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('peluang.show', $opp->id) }}" 
                                class="w-full py-3 px-4 rounded-2xl bg-brand-navy-900 hover:bg-brand-teal-600 text-white font-extrabold text-xs text-center transition-all duration-200 shadow-xs hover:shadow block">
                                Cek Kelayakan & Lamar &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 p-10 bg-white rounded-3xl border border-slate-200 text-center text-xs text-slate-500 font-medium">
                        Belum ada lowongan terbit. Silakan masuk sebagai perusahaan mitra untuk mendaftarkan lowongan baru.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4. EMPAT PILAR TATA KELOLA CLOSED-LOOP GOVERNANCE (BENTO GRID) -->
    <section id="tata-kelola" class="py-18 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-2">
                <span class="text-3xs uppercase font-extrabold tracking-widest text-brand-navy-800 bg-brand-navy-50 px-3 py-1 rounded-full border border-brand-navy-200">
                    SISTEM PENJAMINAN MUTU NASIONAL
                </span>
                <h2 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight mt-2">
                    Empat Pilar Tata Kelola Magang Berkelanjutan
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-2xl mx-auto">
                    Menghilangkan ketidakpastian birokrasi kampus dan risiko penolakan konversi SKS di akhir semester melalui mekanisme closed-loop berbasis Jurusan yang terintegrasi.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Pilar 1 -->
                <div class="p-6 sm:p-7 rounded-3xl bg-slate-50/80 border border-slate-200 hover:border-brand-navy-700 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-between space-y-5">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-brand-navy-900 text-white font-black flex items-center justify-center text-base shadow-md shadow-brand-navy-950/20">
                            01
                        </div>
                        <h3 class="text-sm font-extrabold text-slate-900">Eligibility Lens Deterministik</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Pengecekan kecocokan syarat akademik (Semester &ge; 5, SKS Lulus &ge; 90, IPK &ge; 3.00) sesuai aturan Jurusan secara transparan sebelum mahasiswa mengajukan lamaran ke industri.
                        </p>
                    </div>
                    <span class="text-4xs font-mono font-extrabold text-brand-navy-800 uppercase tracking-wider block">Audit Syarat Objektif</span>
                </div>

                <!-- Pilar 2 -->
                <div class="p-6 sm:p-7 rounded-3xl bg-slate-50/80 border border-slate-200 hover:border-brand-corporate-600 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-between space-y-5">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-brand-corporate-600 text-white font-black flex items-center justify-center text-base shadow-md shadow-brand-corporate-600/20">
                            02
                        </div>
                        <h3 class="text-sm font-extrabold text-slate-900">Seleksi Langsung HR Mitra</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Mitra industri menerima pelamar sesuai Jurusan sasaran, menjadwalkan wawancara teknis, dan mengonfirmasi penerimaan mahasiswa dalam kuota maksimal 3 lamaran aktif.
                        </p>
                    </div>
                    <span class="text-4xs font-mono font-extrabold text-brand-corporate-700 uppercase tracking-wider block">Jalur Rekrutmen Sah</span>
                </div>

                <!-- Pilar 3 -->
                <div class="p-6 sm:p-7 rounded-3xl bg-slate-50/80 border border-slate-200 hover:border-brand-gold-500 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-between space-y-5">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-brand-gold-500 text-brand-navy-950 font-black flex items-center justify-center text-base shadow-md shadow-brand-gold-500/20">
                            03
                        </div>
                        <h3 class="text-sm font-extrabold text-slate-900">Gemini AI Smart Scheduler</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Penerimaan mahasiswa memicu audit AI yang merumuskan 24 minggu (5 fase milestone) setara 960 jam kerja diselaraskan dengan capaian pembelajaran Jurusan.
                        </p>
                    </div>
                    <span class="text-4xs font-mono font-extrabold text-amber-800 uppercase tracking-wider block">Kurikulum 20 SKS Presisi</span>
                </div>

                <!-- Pilar 4 -->
                <div class="p-6 sm:p-7 rounded-3xl bg-slate-50/80 border border-slate-200 hover:border-brand-teal-500 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-between space-y-5">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-brand-teal-600 text-white font-black flex items-center justify-center text-base shadow-md shadow-brand-teal-600/20">
                            04
                        </div>
                        <h3 class="text-sm font-extrabold text-slate-900">E-Signature & Surat Tugas Sah</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Dosen Pembimbing dari Jurusan mahasiswa meninjau dan mengesahkan via magic link, menerbitkan Surat Tugas resmi ber-barcode verifikasi publik yang sah demi hukum.
                        </p>
                    </div>
                    <span class="text-4xs font-mono font-extrabold text-brand-teal-800 uppercase tracking-wider block">Kepastian Hukum MBKM</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. WIDGET PUBLIK VERIFIKASI KEABSAHAN DOKUMEN (DEEP NAVY AMBIENT GLOW) -->
    <section id="verifikasi-dokumen" class="py-20 bg-gradient-to-br from-brand-navy-950 via-slate-900 to-brand-navy-900 text-white relative overflow-hidden">
        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-brand-teal-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-6">
            
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-3xs font-extrabold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Portal Verifikasi Publik UU ITE & Lembaga Akademik</span>
            </div>

            <h2 class="text-2xl sm:text-4xl font-black tracking-tight text-white">
                Pojok Verifikasi Keaslian Surat Tugas Magang
            </h2>

            <p class="text-xs sm:text-sm text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Mitra industri, dinas ketenagakerjaan, dan instansi evaluator dapat memverifikasi keabsahan dokumen penugasan magang mahasiswa secara langsung melalui pangkalan data terintegrasi MAGANGNUSA.
            </p>

            <!-- Form Pencarian Surat Tugas (Glassmorphic Input) -->
            <form action="{{ route('surat.lookup') }}" method="POST" class="max-w-xl mx-auto mt-6">
                @csrf
                <div class="flex flex-col sm:flex-row gap-2 bg-white/10 p-2 rounded-2xl border border-white/20 backdrop-blur-md shadow-lg">
                    <input type="text" name="token_or_number" required
                        placeholder="Contoh: itb-letter-sample-token-2026 atau No. 342/IT1.C01/PP/2026"
                        class="flex-1 px-4 py-3 rounded-xl bg-white text-slate-900 text-xs font-mono placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-teal-500">
                    <button type="submit" 
                        class="px-5 py-3 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-slate-950 font-black text-xs transition shrink-0 flex items-center justify-center gap-1.5 shadow-md">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Periksa Keabsahan &rarr;</span>
                    </button>
                </div>
            </form>

            @if ($sampleVerifiedLetter)
                <div class="pt-4 text-3xs text-slate-400">
                    <span>Uji Dokumen Terverifikasi Demo: </span>
                    <a href="{{ route('surat.tugas', $sampleVerifiedLetter->verification_token) }}" 
                        class="text-brand-teal-300 font-mono font-bold hover:underline">
                        {{ $sampleVerifiedLetter->official_letter_number ?? 'itb-letter-sample-token-2026' }} (Klik untuk Buka) &rarr;
                    </a>
                </div>
            @endif

        </div>
    </section>

    <!-- 6. PRINSIP TRANSPARANSI STATUS (BENTO CARD ARCHITECTURE) -->
    <section class="py-16 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden bg-gradient-to-br from-brand-navy-950 via-slate-900 to-brand-navy-900 text-white rounded-3xl p-8 sm:p-12 shadow-xl space-y-6">
                <div class="absolute -right-16 -top-16 w-64 h-64 bg-brand-corporate-500/15 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative z-10 max-w-3xl space-y-2">
                    <span class="text-4xs uppercase font-extrabold tracking-widest text-brand-gold-400 bg-white/10 px-3 py-1 rounded-full border border-white/15">Prinsip Transparansi MVP</span>
                    <h2 class="text-xl sm:text-2xl font-black mt-2">Makna Status Terverifikasi di MAGANGNUSA</h2>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        Kami tidak menggabungkan status menjadi satu label general. Seluruh status dipisahkan secara tegas agar mahasiswa dan instansi mendapatkan informasi yang akurat dan dapat dipertanggungjawabkan:
                    </p>
                </div>

                <div class="relative z-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                    <div class="backdrop-blur-md bg-white/10 p-5 rounded-2xl border border-white/15 hover:bg-white/15 transition">
                        <p class="font-extrabold text-brand-teal-300 mb-1">1. Status Kerja Sama</p>
                        <p class="text-slate-300 text-2xs leading-relaxed">Terverifikasi Kampus · Mandiri / Belum Diketahui · Kedaluwarsa</p>
                    </div>

                    <div class="backdrop-blur-md bg-white/10 p-5 rounded-2xl border border-white/15 hover:bg-white/15 transition">
                        <p class="font-extrabold text-brand-corporate-300 mb-1">2. Status Peluang</p>
                        <p class="text-slate-300 text-2xs leading-relaxed">Aktif Terverifikasi · Ditutup · Dalam Peninjauan Kuota</p>
                    </div>

                    <div class="backdrop-blur-md bg-white/10 p-5 rounded-2xl border border-white/15 hover:bg-white/15 transition">
                        <p class="font-extrabold text-brand-gold-300 mb-1">3. Aturan Akademik</p>
                        <p class="text-slate-300 text-2xs leading-relaxed">Disahkan Jurusan · Draf Rekomendasi AI · Perlu Konfirmasi</p>
                    </div>

                    <div class="backdrop-blur-md bg-white/10 p-5 rounded-2xl border border-white/15 hover:bg-white/15 transition">
                        <p class="font-extrabold text-emerald-300 mb-1">4. Hasil Evaluasi Mandiri</p>
                        <p class="text-slate-300 text-2xs leading-relaxed">Memenuhi Syarat · Tidak Memenuhi · Perlu Bimbingan Dosen</p>
                    </div>
                </div>

                <div class="relative z-10 pt-4 border-t border-white/15 text-3xs text-slate-400 leading-relaxed">
                    <strong class="text-slate-200">Batasan Hukum & Akademik:</strong>
                    Status "Memenuhi" pada sistem berarti mahasiswa cocok dengan aturan Jurusan yang tercatat pada versi regulasi saat evaluasi dijalankan. Hal ini bukan jaminan izin sepihak tanpa konfirmasi resmi pimpinan akademik kampus atau jaminan otomatis diterima perusahaan.
                </div>
            </div>
        </div>
    </section>

</x-app-layout>
