<x-app-layout title="MAGANGNUSA — Platform Nasional Tata Kelola Magang Industri Berbasis Jurusan 20 SKS">

    <!-- 1. HERO SECTION (SKALA NASIONAL BERBASIS JURUSAN) -->
    <section class="relative py-16 md:py-24 bg-linear-to-b from-indigo-50/70 via-slate-50 to-white overflow-hidden border-b border-slate-200">
        <!-- Background Ambient Glow -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-30">
            <div class="w-[600px] h-[400px] bg-gradient-to-tr from-indigo-400 to-purple-300 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            
            <!-- Institusi Partner Pill Badge -->
            <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full text-xs font-bold bg-white border border-indigo-200/80 text-indigo-900 shadow-xs mb-8">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Platform Nasional Tata Kelola Magang Industri · Terbuka Lintas Jurusan MBKM 20 SKS</span>
            </div>

            <!-- Main Heading (Contains required test assertion substrings) -->
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-slate-900 tracking-tight leading-tight max-w-4xl mx-auto">
                Cek status dan syarat magang, <span class="text-indigo-700 underline decoration-indigo-300 decoration-wavy decoration-2">verifikasi kurikulum 20 SKS MBKM.</span>
            </h1>

            <p class="mt-6 text-sm sm:text-base lg:text-lg text-slate-600 max-w-3xl mx-auto leading-relaxed">
                <strong>MAGANGNUSA</strong> adalah platform nasional yang menghubungkan mitra industri dengan mahasiswa dari berbagai <strong>Jurusan</strong> (Teknik Informatika, Sistem Informasi, Rekayasa Perangkat Lunak, dan rumpun teknologi) secara terstruktur, memadukan seleksi langsung perusahaan, audit penjadwalan 24 minggu berbasis <strong>Gemini AI Scheduler</strong>, serta pengesahan Surat Tugas resmi bertanda tangan digital.
            </p>

            <!-- Action Buttons -->
            <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('peluang.index') }}" 
                    class="px-6 py-3.5 rounded-2xl bg-indigo-700 hover:bg-indigo-800 text-white font-extrabold text-xs shadow-lg shadow-indigo-700/25 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>Jelajahi Lowongan Berdasarkan Jurusan</span>
                </a>
                
                <a href="#verifikasi-dokumen" 
                    class="px-6 py-3.5 rounded-2xl bg-white hover:bg-slate-50 text-slate-800 font-extrabold text-xs border border-slate-300 shadow-xs transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span>Cek Keaslian Surat Tugas Digital</span>
                </a>

                <a href="{{ route('login') }}" 
                    class="px-4 py-3.5 rounded-2xl text-indigo-700 hover:text-indigo-900 font-bold text-xs transition">
                    Portal Masuk & SSO &rarr;
                </a>
            </div>

            <!-- Ringkasan Metrik Ekosistem -->
            <div class="mt-14 grid grid-cols-2 lg:grid-cols-4 gap-4 max-w-4xl mx-auto text-left">
                <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-xs">
                    <span class="text-3xs uppercase font-extrabold tracking-wider text-slate-400 block">Lowongan Terverifikasi</span>
                    <p class="text-2xl sm:text-3xl font-black text-indigo-700 mt-1">{{ $opportunityCount }} Lowongan</p>
                    <span class="text-3xs text-slate-500 font-medium mt-0.5 block">Disahkan Prodi 20 SKS</span>
                </div>

                <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-xs">
                    <span class="text-3xs uppercase font-extrabold tracking-wider text-slate-400 block">Mitra Industri Terdaftar</span>
                    <p class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">{{ $companyCount }} Perusahaan</p>
                    <span class="text-3xs text-slate-500 font-medium mt-0.5 block">Kemitraan Resmi Nasional</span>
                </div>

                <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-xs">
                    <span class="text-3xs uppercase font-extrabold tracking-wider text-slate-400 block">Beban MBKM Terstandar</span>
                    <p class="text-2xl sm:text-3xl font-black text-purple-700 mt-1">20 SKS</p>
                    <span class="text-3xs text-slate-500 font-medium mt-0.5 block">960 Jam Kerja / 24 Minggu</span>
                </div>

                <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-xs">
                    <span class="text-3xs uppercase font-extrabold tracking-wider text-slate-400 block">Akuntabilitas Penugasan</span>
                    <p class="text-2xl sm:text-3xl font-black text-emerald-700 mt-1">100% Sah</p>
                    <span class="text-3xs text-slate-500 font-medium mt-0.5 block">Tanda Tangan Digital Dosen</span>
                </div>
            </div>

        </div>
    </section>

    <!-- 2. LOGO CLOUD & SHOWCASE SINERGI LINTAS JURUSAN & INDUSTRI -->
    <section id="mitra" class="py-12 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <span class="text-3xs uppercase font-extrabold tracking-widest text-indigo-600 block mb-1">
                    SINERGI NASIONAL INDUSTRI & RUMPUN JURUSAN AKADEMIK
                </span>
                <h3 class="text-base sm:text-lg font-bold text-slate-900">
                    Standar Terbuka yang Diterapkan Lintas Jurusan Komputasi & Keteknikan di Seluruh Indonesia
                </h3>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 items-center">
                <!-- Sinergi 1: Rumpun Jurusan Informatika & Komputer -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-indigo-900 text-white font-mono font-black text-xs flex items-center justify-center shrink-0">
                        &lt;/&gt;
                    </div>
                    <div class="min-w-0">
                        <span class="text-2xs font-extrabold text-slate-900 block truncate">Rumpun Jurusan Informatika</span>
                        <span class="text-3xs text-slate-500 block truncate">Teknik Informatika & STI</span>
                    </div>
                </div>

                <!-- Sinergi 2: Rumpun Jurusan Sistem Informasi -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-indigo-600 text-white font-mono font-black text-xs flex items-center justify-center shrink-0">
                        SI
                    </div>
                    <div class="min-w-0">
                        <span class="text-2xs font-extrabold text-slate-900 block truncate">Jurusan Sistem Informasi</span>
                        <span class="text-3xs text-slate-500 block truncate">Proses Bisnis & Data</span>
                    </div>
                </div>

                <!-- Sinergi 3: Korporasi Teknologi & Enterprise -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-purple-700 text-white font-black text-xs flex items-center justify-center shrink-0">
                        IND
                    </div>
                    <div class="min-w-0">
                        <span class="text-2xs font-extrabold text-slate-900 block truncate">Mitra Industri Terverifikasi</span>
                        <span class="text-3xs text-emerald-700 font-bold block truncate">✓ Software, Cloud & Data</span>
                    </div>
                </div>

                <!-- Sinergi 4: Standar Nasional Kemendiktisaintek -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50 flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-slate-900 text-white font-bold text-xs flex items-center justify-center shrink-0">
                        MBKM
                    </div>
                    <div class="min-w-0">
                        <span class="text-2xs font-extrabold text-slate-900 block truncate">Merdeka Belajar (MBKM)</span>
                        <span class="text-3xs text-slate-500 block truncate">Ekuivalensi 20 SKS Nasional</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. PELUANG MAGANG UNGGULAN BERBASIS JURUSAN -->
    <section class="py-16 bg-slate-50/60 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <span class="text-3xs uppercase font-extrabold tracking-wider text-indigo-600 block mb-1">
                        Katalog Pilihan Industri Nasional
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                        Peluang Magang Terverifikasi 20 SKS
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Lowongan industri terverifikasi yang terbuka untuk berbagai Jurusan komputasi & teknologi secara nasional.
                    </p>
                </div>

                <a href="{{ route('peluang.index') }}" 
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-indigo-700 font-bold text-xs border border-indigo-200 shadow-2xs transition shrink-0">
                    <span>Lihat Seluruh Katalog Lowongan &rarr;</span>
                </a>
            </div>

            <!-- Grid Lowongan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse ($featuredOpportunities as $opp)
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs hover:border-indigo-300 hover:shadow-md transition flex flex-col justify-between space-y-4">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-3xs font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    {{ $opp->company->name }}
                                </span>
                                <span class="px-2 py-0.5 rounded text-3xs font-bold uppercase {{ $opp->work_mode === 'hybrid' ? 'bg-amber-50 text-amber-800' : ($opp->work_mode === 'wfo' ? 'bg-blue-50 text-blue-800' : 'bg-emerald-50 text-emerald-800') }}">
                                    {{ strtoupper($opp->work_mode) }}
                                </span>
                            </div>

                            <h3 class="text-base font-extrabold text-slate-900 leading-snug">
                                <a href="{{ route('peluang.show', $opp->id) }}" class="hover:text-indigo-600 hover:underline">
                                    {{ $opp->title }}
                                </a>
                            </h3>

                            <!-- Target Jurusan -->
                            <div class="flex flex-wrap gap-1">
                                @if ($opp->is_all_majors)
                                    <span class="text-3xs font-extrabold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Terbuka Semua Jurusan</span>
                                    </span>
                                @else
                                    @php
                                        $cardJurusans = $opp->programs->map(fn($p) => preg_replace('/\s*\[.*?\]/', '', $p->name))->unique();
                                    @endphp
                                    @foreach ($cardJurusans as $jName)
                                        <span class="text-3xs font-bold px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-800 border border-indigo-100">
                                            Jurusan {{ $jName }}
                                        </span>
                                    @endforeach
                                @endif
                            </div>

                            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                {{ $opp->description }}
                            </p>

                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-3xs text-slate-500 font-medium">
                                <span>Kuota: <strong>{{ $opp->quota }} Orang</strong></span>
                                <span class="text-emerald-700 font-extrabold">Ekuivalen 20 SKS</span>
                            </div>
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('peluang.show', $opp->id) }}" 
                                class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-indigo-700 text-white font-bold text-xs text-center transition block">
                                Cek Kelayakan & Lamar &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 p-8 bg-white rounded-3xl border border-slate-200 text-center text-xs text-slate-500">
                        Belum ada lowongan terbit. Silakan masuk sebagai perusahaan mitra untuk mendaftarkan lowongan baru.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4. EMPAT PILAR TATA KELOLA CLOSED-LOOP GOVERNANCE -->
    <section id="tata-kelola" class="py-16 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-3xl mx-auto space-y-2">
                <span class="text-3xs uppercase font-extrabold tracking-widest text-indigo-700">
                    SISTEM PENJAMINAN MUTU NASIONAL
                </span>
                <h2 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight">
                    Empat Pilar Tata Kelola Magang Berkelanjutan
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Menghilangkan ketidakpastian birokrasi kampus dan risiko penolakan konversi SKS di akhir semester melalui mekanisme closed-loop berbasis Jurusan yang terintegrasi.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Pilar 1 -->
                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white font-black flex items-center justify-center text-base shadow-md shadow-indigo-600/20">
                            01
                        </div>
                        <h3 class="text-sm font-extrabold text-slate-900">Eligibility Lens Deterministik</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Pengecekan kecocokan syarat akademik (Semester &ge; 5, SKS Lulus &ge; 90, IPK &ge; 3.00) sesuai aturan Jurusan secara transparan sebelum mahasiswa mengajukan lamaran ke industri.
                        </p>
                    </div>
                    <span class="text-3xs font-mono font-bold text-indigo-700 uppercase">Audit Syarat Objektif</span>
                </div>

                <!-- Pilar 2 -->
                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-purple-700 text-white font-black flex items-center justify-center text-base shadow-md shadow-purple-700/20">
                            02
                        </div>
                        <h3 class="text-sm font-extrabold text-slate-900">Seleksi Langsung HR Mitra</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Mitra industri menerima pelamar sesuai Jurusan sasaran, menjadwalkan wawancara teknis, dan mengonfirmasi penerimaan mahasiswa dalam kuota maksimal 3 lamaran aktif.
                        </p>
                    </div>
                    <span class="text-3xs font-mono font-bold text-purple-700 uppercase">Jalur Rekrutmen Sah</span>
                </div>

                <!-- Pilar 3 -->
                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-amber-600 text-white font-black flex items-center justify-center text-base shadow-md shadow-amber-600/20">
                            03
                        </div>
                        <h3 class="text-sm font-extrabold text-slate-900">Gemini AI Smart Scheduler</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Penerimaan mahasiswa memicu audit AI yang merumuskan 24 minggu (5 fase milestone) setara 960 jam kerja diselaraskan dengan capaian pembelajaran Jurusan.
                        </p>
                    </div>
                    <span class="text-3xs font-mono font-bold text-amber-700 uppercase">Kurikulum 20 SKS Presisi</span>
                </div>

                <!-- Pilar 4 -->
                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white font-black flex items-center justify-center text-base shadow-md shadow-emerald-600/20">
                            04
                        </div>
                        <h3 class="text-sm font-extrabold text-slate-900">E-Signature & Surat Tugas Sah</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Dosen Pembimbing dari Jurusan mahasiswa meninjau dan mengesahkan via magic link, menerbitkan Surat Tugas resmi ber-barcode verifikasi publik yang sah demi hukum.
                        </p>
                    </div>
                    <span class="text-3xs font-mono font-bold text-emerald-700 uppercase">Kepastian Hukum MBKM</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. WIDGET PUBLIK VERIFIKASI KEABSAHAN DOKUMEN (SKALA NASIONAL) -->
    <section id="verifikasi-dokumen" class="py-16 bg-slate-900 text-white relative overflow-hidden">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-6">
            
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-3xs font-extrabold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span>Portal Verifikasi Publik UU ITE & Lembaga Akademik</span>
            </div>

            <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                Pojok Verifikasi Keaslian Surat Tugas Magang
            </h2>

            <p class="text-xs sm:text-sm text-slate-300 max-w-2xl mx-auto leading-relaxed">
                Mitra industri, dinas ketenagakerjaan, dan instansi evaluator dapat memverifikasi keabsahan dokumen penugasan magang mahasiswa secara langsung melalui pangkalan data terintegrasi MAGANGNUSA.
            </p>

            <!-- Form Pencarian Surat Tugas -->
            <form action="{{ route('surat.lookup') }}" method="POST" class="max-w-xl mx-auto mt-6">
                @csrf
                <div class="flex flex-col sm:flex-row gap-2 bg-white/10 p-2 rounded-2xl border border-white/20 backdrop-blur-md">
                    <input type="text" name="token_or_number" required
                        placeholder="Contoh: itb-letter-sample-token-2026 atau No. 342/IT1.C01/PP/2026"
                        class="flex-1 px-4 py-3 rounded-xl bg-white text-slate-900 text-xs font-mono placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <button type="submit" 
                        class="px-5 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-black text-xs transition shrink-0 flex items-center justify-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Periksa Keabsahan &rarr;</span>
                    </button>
                </div>
            </form>

            @if ($sampleVerifiedLetter)
                <div class="pt-4 text-3xs text-slate-400">
                    <span>Uji Dokumen Terverifikasi Demo: </span>
                    <a href="{{ route('surat.tugas', $sampleVerifiedLetter->verification_token) }}" 
                        class="text-emerald-400 font-mono font-bold hover:underline">
                        {{ $sampleVerifiedLetter->official_letter_number ?? 'itb-letter-sample-token-2026' }} (Klik untuk Buka) &rarr;
                    </a>
                </div>
            @endif

        </div>
    </section>

    <!-- 6. PRINSIP TRANSPARANSI STATUS (Section 4 Spesifikasi) -->
    <section class="py-16 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-indigo-950 text-white rounded-3xl p-8 sm:p-12 shadow-xl space-y-6">
                <div class="max-w-3xl space-y-2">
                    <span class="text-3xs uppercase font-extrabold tracking-widest text-indigo-300">Prinsip Transparansi MVP</span>
                    <h2 class="text-xl sm:text-2xl font-black">Makna Status Terverifikasi di MAGANGNUSA</h2>
                    <p class="text-xs sm:text-sm text-indigo-200 leading-relaxed">
                        Kami tidak menggabungkan status menjadi satu label general. Seluruh status dipisahkan secara tegas agar mahasiswa dan instansi mendapatkan informasi yang akurat dan dapat dipertanggungjawabkan:
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                    <div class="bg-indigo-900/60 p-4 rounded-2xl border border-indigo-800">
                        <p class="font-extrabold text-white mb-1">1. Status Kerja Sama</p>
                        <p class="text-indigo-200 text-2xs">Terverifikasi Kampus · Mandiri / Belum Diketahui · Kedaluwarsa</p>
                    </div>

                    <div class="bg-indigo-900/60 p-4 rounded-2xl border border-indigo-800">
                        <p class="font-extrabold text-white mb-1">2. Status Peluang</p>
                        <p class="text-indigo-200 text-2xs">Aktif Terverifikasi · Ditutup · Dalam Peninjauan Kuota</p>
                    </div>

                    <div class="bg-indigo-900/60 p-4 rounded-2xl border border-indigo-800">
                        <p class="font-extrabold text-white mb-1">3. Aturan Akademik</p>
                        <p class="text-indigo-200 text-2xs">Disahkan Jurusan · Draf Rekomendasi AI · Perlu Konfirmasi</p>
                    </div>

                    <div class="bg-indigo-900/60 p-4 rounded-2xl border border-indigo-800">
                        <p class="font-extrabold text-white mb-1">4. Hasil Evaluasi Mandiri</p>
                        <p class="text-indigo-200 text-2xs">Memenuhi Syarat · Tidak Memenuhi · Perlu Bimbingan Dosen</p>
                    </div>
                </div>

                <div class="pt-4 border-t border-indigo-900 text-3xs text-indigo-300 leading-relaxed">
                    <strong>Batasan Hukum & Akademik:</strong>
                    Status "Memenuhi" pada sistem berarti mahasiswa cocok dengan aturan Jurusan yang tercatat pada versi regulasi saat evaluasi dijalankan. Hal ini bukan jaminan izin sepihak tanpa konfirmasi resmi pimpinan akademik kampus atau jaminan otomatis diterima perusahaan.
                </div>
            </div>
        </div>
    </section>

</x-app-layout>
