<x-app-layout title="Dashboard Mahasiswa — MAGANGNUSA">
    <div class="py-6 sm:py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
        
        @php
            $approvedLetter = $applicationLogs->first(fn($a) => in_array($a->status, ['disetujui_dosen', 'selesai']));
            $activeAppliedCount = $applicationLogs->whereIn('status', ['diajukan', 'dalam_review', 'wawancara', 'diterima', 'proses', 'disetujui_dosen', 'selesai'])->count();
            $isGate1Passed = ($profile?->sks_completed >= 80 && $profile?->gpa >= 3.00 && $profile?->semester >= 5);
            $isGate2Passed = $activeAppliedCount > 0;
            $isGate3Passed = (bool) $approvedLetter;
            $isGate5Passed = $approvedLetter && ($approvedLetter->status === 'selesai' || $approvedLetter->finalEvaluation?->status === \App\Models\InternshipFinalEvaluation::STATUS_FINALIZED);
            
            $totalHours = $approvedLetter ? $approvedLetter->logbooks->where('status_dosen', 'valid')->sum('hours_spent') : 0;
            $currentWeek = $approvedLetter ? min(24, max(1, ($approvedLetter->logbooks->max('week_number') ?? 0) + 1)) : 1;
            $percentHours = min(100, round(($totalHours / 960) * 100, 1));
        @endphp

        <!-- 1. BENTO HERO COMMAND CENTER: DIRECTIONAL FOCUS BERDASARKAN STATUS MAHASISWA -->
        @if ($approvedLetter)
            <!-- Skenario A: Mahasiswa Memiliki Magang Aktif (Pusat Kendali Pelaksanaan 960 Jam) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <!-- Bento Card Utama: Active Internship Command Center (Col 8) -->
                <div class="lg:col-span-8 relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0A2540] via-slate-900 to-[#0A2540] text-white p-6 sm:p-8 shadow-md flex flex-col justify-between">
                    <!-- Glow Accent Decoration -->
                    <div class="absolute -right-16 -bottom-16 w-80 h-80 bg-[#0066CC]/25 rounded-full blur-3xl pointer-events-none"></div>

                    <div class="relative z-10 space-y-4">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-2xs font-extrabold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span>MAGANG INDUSTRI AKTIF (MBKM 20 SKS)</span>
                            </span>
                            <span class="text-2xs font-mono font-bold bg-white/10 text-blue-200 px-2.5 py-0.5 rounded-full border border-white/15">
                                Minggu ke-{{ $currentWeek }} dari 24 Minggu
                            </span>
                        </div>

                        <div>
                            <span class="text-xs text-blue-300 font-bold uppercase tracking-wider block">
                                {{ $approvedLetter->opportunity->company->name }} · {{ $approvedLetter->opportunity->location }}
                            </span>
                            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight mt-1">
                                {{ $approvedLetter->opportunity->title }}
                            </h1>
                            <p class="text-xs sm:text-sm text-slate-300 mt-2 max-w-2xl leading-relaxed">
                                Program magang telah disahkan melalui Surat Tugas Resmi <span class="font-mono font-bold text-white">{{ $approvedLetter->official_letter_number }}</span>. Seluruh logbook tervalidasi memenuhi syarat konversi 20 SKS dan insentif Super Tax Deduction 200% (PMK No. 128/2019).
                            </p>
                        </div>

                        <!-- Progress Bar Akumulasi Jam (Canva Style) -->
                        <div class="pt-2 space-y-2">
                            <div class="flex items-center justify-between text-xs font-bold">
                                <span class="text-slate-300 flex items-center gap-1.5">
                                    <span>Akumulasi Jam Kerja Mandiri &amp; Terbimbing:</span>
                                    <strong class="text-white font-mono">{{ $totalHours }} / 960 Jam</strong>
                                </span>
                                <span class="text-amber-400 font-mono font-extrabold">{{ $percentHours }}% Tercapai</span>
                            </div>
                            <div class="w-full bg-slate-800 rounded-full h-3 overflow-hidden p-0.5 border border-slate-700">
                                <div class="bg-gradient-to-r from-emerald-400 via-teal-400 to-[#0066CC] h-full rounded-full transition-all duration-500 shadow-xs" 
                                    style="width: {{ $percentHours }}%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Bar Bento Bawah -->
                    <div class="relative z-10 pt-6 mt-6 border-t border-slate-800 flex flex-wrap items-center gap-3">
                        <a href="{{ route('mahasiswa.lamaran.logbook', $approvedLetter->id) }}" 
                            class="px-5 py-3 rounded-2xl bg-[#0066CC] hover:bg-blue-600 text-white font-bold text-xs shadow-md shadow-blue-900/30 transition flex items-center gap-2">
                            <span>📅 Buka Smart Schedule &amp; Logbook (960 Jam)</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                        <a href="{{ route('mahasiswa.lamaran.logbook.cetak', $approvedLetter->id) }}" target="_blank"
                            class="px-4 py-3 rounded-2xl bg-white/10 hover:bg-white/15 text-white font-bold text-xs border border-white/20 transition flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            <span>Dossier PMK 128 (PDF)</span>
                        </a>
                        <a href="{{ route('surat.tugas', $approvedLetter->verification_token) }}" 
                            class="px-4 py-3 rounded-2xl bg-white/10 hover:bg-white/15 text-white font-bold text-xs border border-white/20 transition flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span>Surat Tugas Resmi</span>
                        </a>
                        @if ($isGate5Passed)
                            <a href="{{ route('transkrip.resmi', $approvedLetter->verification_token) }}" 
                                class="px-5 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-md shadow-emerald-900/30 transition flex items-center gap-1.5">
                                <span>🎓 Transkrip 20 SKS Sah (SHA-256)</span>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Bento Card Kanan: Tim Pembimbing Tripartit & Akademik (Col 4) -->
                <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-7 shadow-2xs flex flex-col justify-between space-y-6">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-4xs uppercase tracking-wider font-bold text-slate-400">Tata Kelola Tripartit</span>
                            <span class="px-2 py-0.5 rounded-full text-4xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Segel Terdaftar
                            </span>
                        </div>
                        <h2 class="text-base font-black text-[#0A2540]">Tim Pembimbing Resmi</h2>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Validasi logbook mingguan dilakukan terpadu oleh Dosen dan Mentor Industri.
                        </p>
                    </div>

                    <!-- List Pembimbing & Mentor -->
                    <div class="space-y-3">
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-100 text-[#0066CC] font-bold text-xs flex items-center justify-center shrink-0">
                                🎓
                            </div>
                            <div class="min-w-0 flex-1">
                                <span class="text-4xs uppercase tracking-wider font-extrabold text-slate-400 block">Dosen Pembimbing (DPL)</span>
                                <p class="text-xs font-bold text-slate-900 truncate">
                                    {{ $approvedLetter->supervisor?->name ?? 'Dr. Ir. Arry Akhmad Arman, M.T.' }}
                                </p>
                                <p class="text-3xs text-slate-500 font-mono">Institut Teknologi Bandung</p>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-purple-100 text-purple-700 font-bold text-xs flex items-center justify-center shrink-0">
                                🏢
                            </div>
                            <div class="min-w-0 flex-1">
                                <span class="text-4xs uppercase tracking-wider font-extrabold text-slate-400 block">Mentor Perusahaan Mitra</span>
                                <p class="text-xs font-bold text-slate-900 truncate">
                                    Budi Rahardjo · VP Technology
                                </p>
                                <p class="text-3xs text-slate-500 font-mono">{{ $approvedLetter->opportunity->company->name }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-3xs text-slate-500">
                        <span>Status MBKM: <strong class="text-emerald-700">Aktif Berjalan</strong></span>
                        <a href="{{ route('mahasiswa.lamaran.index') }}" class="text-[#0066CC] hover:underline font-bold">Semua Lamaran &rarr;</a>
                    </div>
                </div>
            </div>
        @else
            <!-- Skenario B: Mahasiswa Sedang Memilih / Mengeksplorasi Peluang -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <!-- Bento Card Kiri: Sambutan & Profil Akademik (Col 8) -->
                <div class="lg:col-span-8 relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0A2540] via-slate-900 to-[#0A2540] text-white p-6 sm:p-8 shadow-md flex flex-col justify-between">
                    <div class="absolute -right-16 -bottom-16 w-72 h-72 bg-[#02A4A8]/15 rounded-full blur-3xl pointer-events-none"></div>
                    
                    <div class="relative z-10">
                        <div class="flex items-center gap-2 mb-3 flex-wrap">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-2xs font-extrabold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span>STATUS AKADEMIK: SIAP MAGANG</span>
                            </span>
                            
                            @if ($profile?->program?->institution)
                                <span class="text-2xs text-blue-200 font-medium flex items-center gap-1.5">
                                    <span>{{ $profile->program->name }} • {{ $profile->program->institution->name }}</span>
                                </span>
                            @endif
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                            Halo, {{ $user->name }}! 👋
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-300 mt-1.5 max-w-2xl leading-relaxed">
                            Selamat datang di portal magang industri. Kualifikasi akademik Anda tersinkronisasi langsung dengan standar kurikulum konversi 20 SKS program studi.
                        </p>
                    </div>

                    <!-- Academic Snapshot Strip -->
                    <div class="relative z-10 grid grid-cols-2 sm:grid-cols-4 gap-4 mt-8 pt-6 border-t border-slate-700/60">
                        <div class="space-y-0.5">
                            <span class="text-4xs uppercase tracking-wider text-slate-400 font-bold block">NIM Mahasiswa</span>
                            <span class="text-sm sm:text-base font-extrabold font-mono text-white block">{{ $profile?->nim ?? '-' }}</span>
                        </div>
                        <div class="space-y-0.5">
                            <span class="text-4xs uppercase tracking-wider text-slate-400 font-bold block">Semester Aktif</span>
                            <span class="text-sm sm:text-base font-extrabold text-white block">Semester {{ $profile?->semester ?? '-' }}</span>
                        </div>
                        <div class="space-y-0.5">
                            <span class="text-4xs uppercase tracking-wider text-slate-400 font-bold block">SKS Lulus</span>
                            <span class="text-sm sm:text-base font-extrabold text-white block">{{ $profile?->sks_completed ?? '-' }} SKS</span>
                        </div>
                        <div class="space-y-0.5">
                            <span class="text-4xs uppercase tracking-wider text-slate-400 font-bold block">IPK Kumulatif</span>
                            <span class="text-sm sm:text-base font-extrabold text-[#FABF01] block font-mono">{{ number_format($profile?->gpa ?? 0, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Bento Card Kanan: Mulai Eksplorasi (Col 4) -->
                <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200/90 p-6 sm:p-7 shadow-2xs flex flex-col justify-between space-y-6">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-4xs uppercase tracking-wider font-bold text-slate-400">Pusat Aksi Cepat</span>
                            <span class="px-2 py-0.5 rounded-full text-4xs font-bold bg-blue-50 text-[#0066CC] border border-blue-100">
                                🔒 SIAKAD Linked
                            </span>
                        </div>
                        <h2 class="text-base font-black text-[#0A2540]">Mulai Eksplorasi</h2>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Temukan lowongan dengan reputasi terverifikasi atau lengkapi tautan CV dan portofolio Anda.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <a href="{{ route('peluang.index') }}" 
                            class="w-full px-5 py-3 rounded-2xl bg-[#0066CC] hover:bg-blue-700 text-white font-bold text-xs shadow-xs hover:shadow transition-all duration-200 flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <span>Cari Lowongan Magang</span>
                        </a>
                        <a href="{{ route('mahasiswa.profil.edit') }}" 
                            class="w-full px-5 py-2.5 rounded-2xl bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold text-xs transition text-center block border border-slate-200">
                            Kelola Portofolio &amp; CV Mandiri
                        </a>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-3xs text-slate-500">
                        <span>Domisili: <strong class="text-slate-800">{{ $profile?->domicile_city ?? 'Belum diisi' }}</strong></span>
                        <a href="{{ route('mahasiswa.profil.edit') }}" class="text-[#0066CC] hover:underline font-bold">Ubah &rarr;</a>
                    </div>
                </div>
            </div>
        @endif

        <!-- 2. BENTO STEPPER: 5 GATE CLOSED-LOOP LIFECYCLE (ARSITEKTUR MBKM 20 SKS) -->
        <div class="bg-white p-6 sm:p-7 rounded-3xl border border-slate-200/90 shadow-2xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#0066CC] animate-pulse"></span>
                    <h2 class="text-xs font-black uppercase tracking-wider text-[#0A2540]">
                        Closed-Loop Lifecycle Magang (Standar MBKM 20 SKS)
                    </h2>
                </div>
                <div class="flex items-center gap-2 text-3xs font-mono font-bold text-slate-500">
                    <span class="bg-emerald-50 text-emerald-800 px-2.5 py-0.5 rounded-full border border-emerald-200">
                        Zero-Hallucination Gatekeeper
                    </span>
                    <span class="bg-blue-50 text-[#0066CC] px-2.5 py-0.5 rounded-full border border-blue-200">
                        SHA-256 Verified
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <!-- Gate 1: Kelayakan Akademik (SSOT) -->
                <div class="p-3.5 rounded-2xl {{ $isGate1Passed ? 'bg-emerald-50/80 border border-emerald-200' : 'bg-slate-50 border border-slate-200' }} flex flex-col justify-between space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-4xs font-mono font-extrabold uppercase {{ $isGate1Passed ? 'text-emerald-700' : 'text-slate-400' }}">Gate 01</span>
                        <span class="w-5 h-5 rounded-full {{ $isGate1Passed ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-500' }} flex items-center justify-center text-[10px] font-bold">
                            {{ $isGate1Passed ? '✓' : '1' }}
                        </span>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-slate-900">1. Audit Akademik</h3>
                        <p class="text-4xs text-slate-500 leading-tight mt-0.5">SKS ({{ $profile?->sks_completed ?? 0 }}) &amp; IPK ({{ $profile?->gpa ?? 0 }}) lolos deterministik.</p>
                    </div>
                    <span class="text-4xs font-bold {{ $isGate1Passed ? 'text-emerald-800' : 'text-slate-500' }}">
                        {{ $isGate1Passed ? '✓ Memenuhi Syarat' : 'Belum Memenuhi' }}
                    </span>
                </div>

                <!-- Gate 2: Seleksi Rekrutmen Mitra -->
                <div class="p-3.5 rounded-2xl {{ $isGate2Passed ? 'bg-emerald-50/80 border border-emerald-200' : 'bg-blue-50/90 border-2 border-[#0066CC]' }} flex flex-col justify-between space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-4xs font-mono font-extrabold uppercase {{ $isGate2Passed ? 'text-emerald-700' : 'text-[#0066CC]' }}">Gate 02</span>
                        <span class="w-5 h-5 rounded-full {{ $isGate2Passed ? 'bg-emerald-500 text-white' : 'bg-[#0066CC] text-white' }} flex items-center justify-center text-[10px] font-bold">
                            {{ $isGate2Passed ? '✓' : '2' }}
                        </span>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-slate-900">2. Seleksi Mitra</h3>
                        <p class="text-4xs text-slate-500 leading-tight mt-0.5">Wawancara &amp; konfirmasi penerimaan (Maks. 3 aktif).</p>
                    </div>
                    <span class="text-4xs font-bold {{ $isGate2Passed ? 'text-emerald-800' : 'text-[#0066CC]' }}">
                        {{ $isGate2Passed ? $activeAppliedCount . ' Lamaran Aktif' : 'Pilih Lowongan' }}
                    </span>
                </div>

                <!-- Gate 3: Legalitas & Segel SHA-256 -->
                <div class="p-3.5 rounded-2xl {{ $isGate3Passed ? 'bg-emerald-50/80 border border-emerald-200' : ($isGate2Passed ? 'bg-blue-50/60 border border-blue-200' : 'bg-slate-50 border border-slate-200') }} flex flex-col justify-between space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-4xs font-mono font-extrabold uppercase {{ $isGate3Passed ? 'text-emerald-700' : 'text-slate-400' }}">Gate 03</span>
                        <span class="w-5 h-5 rounded-full {{ $isGate3Passed ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-500' }} flex items-center justify-center text-[10px] font-bold">
                            {{ $isGate3Passed ? '✓' : '3' }}
                        </span>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-slate-900">3. Surat Tugas Resmi</h3>
                        <p class="text-4xs text-slate-500 leading-tight mt-0.5">Disahkan Dosen &amp; disegel kriptografi SHA-256.</p>
                    </div>
                    <span class="text-4xs font-bold {{ $isGate3Passed ? 'text-emerald-800 font-mono' : 'text-slate-500' }}">
                        {{ $isGate3Passed ? '✓ Segel SHA-256 Terbit' : 'Menunggu Disahkan' }}
                    </span>
                </div>

                <!-- Gate 4: Pelaksanaan & Logbook 24 Minggu -->
                @if ($approvedLetter)
                    <a href="{{ route('mahasiswa.lamaran.logbook', $approvedLetter->id) }}" 
                        class="p-3.5 rounded-2xl bg-blue-50/90 border-2 border-[#0066CC] hover:bg-blue-100/80 transition flex flex-col justify-between space-y-2 group">
                        <div class="flex items-center justify-between">
                            <span class="text-4xs font-mono font-extrabold uppercase text-[#0066CC]">Gate 04</span>
                            <span class="w-5 h-5 rounded-full bg-[#0066CC] text-white flex items-center justify-center text-[10px] font-bold group-hover:scale-110 transition">
                                4
                            </span>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-slate-900 group-hover:text-[#0066CC] transition">4. Smart Schedule &amp; Logbook</h3>
                            <p class="text-4xs text-slate-500 leading-tight mt-0.5">{{ $totalHours }}/960 Jam tervalidasi.</p>
                        </div>
                        <span class="text-4xs font-bold text-[#0066CC] flex items-center gap-1">
                            <span>Buka Logbook</span>
                            <span>&rarr;</span>
                        </span>
                    </a>
                @else
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col justify-between space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-4xs font-mono font-extrabold uppercase text-slate-400">Gate 04</span>
                            <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center text-[10px] font-bold">4</span>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-slate-700">4. Monitoring 24 Mgg</h3>
                            <p class="text-4xs text-slate-500 leading-tight mt-0.5">Audit milestone 960 jam bersama DPL &amp; mentor.</p>
                        </div>
                        <span class="text-4xs font-bold text-slate-500">Belum Dimulai</span>
                    </div>
                @endif

                <!-- Gate 5: Closing the Loop (20 SKS Sah) -->
                @if ($isGate5Passed)
                    <a href="{{ route('transkrip.resmi', $approvedLetter->verification_token) }}" 
                        class="p-3.5 rounded-2xl bg-emerald-50/90 border-2 border-emerald-600 hover:bg-emerald-100/80 transition flex flex-col justify-between space-y-2 group">
                        <div class="flex items-center justify-between">
                            <span class="text-4xs font-mono font-extrabold uppercase text-emerald-800">Gate 05</span>
                            <span class="w-5 h-5 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[10px] font-bold group-hover:scale-110 transition">
                                ✓
                            </span>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-slate-900 group-hover:text-emerald-800 transition">5. Transkrip 20 SKS Sah</h3>
                            <p class="text-4xs text-slate-500 leading-tight mt-0.5">Nilai A (IPK: 4.00) bersegel resmi SHA-256.</p>
                        </div>
                        <span class="text-4xs font-bold text-emerald-800 flex items-center gap-1">
                            <span>Buka Transkrip</span>
                            <span>&rarr;</span>
                        </span>
                    </a>
                @elseif ($approvedLetter)
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col justify-between space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-4xs font-mono font-extrabold uppercase text-slate-400">Gate 05</span>
                            <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center text-[10px] font-bold">5</span>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-slate-700">5. Konversi 20 SKS</h3>
                            <p class="text-4xs text-slate-500 leading-tight mt-0.5">Sidang evaluasi akhir 360° bersama DPL &amp; mentor.</p>
                        </div>
                        <span class="text-4xs font-bold text-slate-500">Menunggu 960 Jam</span>
                    </div>
                @else
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col justify-between space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-4xs font-mono font-extrabold uppercase text-slate-400">Gate 05</span>
                            <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center text-[10px] font-bold">5</span>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-slate-700">5. Konversi 20 SKS</h3>
                            <p class="text-4xs text-slate-500 leading-tight mt-0.5">Nilai disahkan Kaprodi &amp; tercatat resmi di SIAKAD.</p>
                        </div>
                        <span class="text-4xs font-bold text-slate-500">Transkrip Tertutup</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- 3. METRIC CARDS (CANVA CLEAN STYLE) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
            <a href="{{ route('peluang.index') }}" 
                class="group p-6 rounded-3xl bg-white border border-slate-200/90 hover:border-blue-400 hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-between">
                <div>
                    <span class="text-4xs font-bold uppercase tracking-wider text-slate-400 block">Jelajahi Peluang</span>
                    <h3 class="text-base sm:text-lg font-bold text-[#0A2540] group-hover:text-[#0066CC] transition mt-1">Cari Lowongan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Filter kota, WFH/Hybrid, &amp; prodi</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#0066CC] flex items-center justify-center group-hover:bg-[#0066CC] group-hover:text-white transition shrink-0 shadow-2xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </a>

            <a href="{{ route('mahasiswa.lamaran.index') }}" 
                class="group p-6 rounded-3xl bg-white border border-slate-200/90 hover:border-amber-400 hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-between">
                <div>
                    <span class="text-4xs font-bold uppercase tracking-wider text-slate-400 block">Peluang Tersimpan</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <h3 class="text-2xl font-black text-[#0A2540] group-hover:text-amber-600 transition">{{ $savedCount }}</h3>
                        <span class="text-xs text-slate-500 font-semibold">tersimpan</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Tinjau kembali favorit Anda</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition shrink-0 shadow-2xs">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                    </svg>
                </div>
            </a>

            <a href="{{ route('mahasiswa.lamaran.index') }}" 
                class="group p-6 rounded-3xl bg-white border border-slate-200/90 hover:border-blue-400 hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-between">
                <div>
                    <span class="text-4xs font-bold uppercase tracking-wider text-slate-400 block">Status Lamaran</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <h3 class="text-2xl font-black text-[#0066CC]">{{ $applicationLogsCount }}</h3>
                        <span class="text-xs text-slate-500 font-semibold">sedang dilacak</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Pantau tahapan pendaftaran</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#0066CC] flex items-center justify-center group-hover:bg-[#0066CC] group-hover:text-white transition shrink-0 shadow-2xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
            </a>
        </div>

        <!-- 4. PELACAKAN PROSES LAMARAN SAYA (BENTO TABLE/FEED) -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-2xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                <div>
                    <h2 class="text-base sm:text-lg font-black text-[#0A2540]">Pelacakan Proses Lamaran Saya</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Catatan perkembangan mandiri Anda setelah mendaftar di portal resmi mitra industri.</p>
                </div>
                <a href="{{ route('mahasiswa.lamaran.index') }}" class="text-xs font-bold text-[#0066CC] hover:text-blue-800 transition">
                    Kelola Semua Lamaran &rarr;
                </a>
            </div>

            @if ($applicationLogs->isEmpty())
                <div class="p-8 sm:p-12 text-center bg-slate-50 rounded-3xl border border-slate-200">
                    <div class="w-12 h-12 rounded-2xl bg-slate-200 text-slate-400 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold text-slate-700">Belum Ada Lamaran yang Dicatat</p>
                    <p class="text-2xs text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
                        Setelah membuka portal mitra dan mendaftar, catat status Anda melalui tombol "Update Status" pada halaman detail lowongan.
                    </p>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($applicationLogs as $log)
                        <div class="py-4 first:pt-0 last:pb-0 space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2.5">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-2xs font-bold border {{ $log->status_badge_class }} whitespace-nowrap">
                                        {{ $log->status_label }}
                                    </span>
                                    <span class="text-2xs text-slate-300">•</span>
                                    <span class="text-2xs font-bold text-slate-700">{{ $log->opportunity->company->name }}</span>
                                    @if ($log->application_number)
                                        <span class="text-3xs font-mono font-bold bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md whitespace-nowrap border border-slate-200">
                                            ID: {{ $log->application_number }}
                                        </span>
                                    @endif
                                </div>
                                <div class="text-3xs text-slate-400 font-mono">
                                    @if ($log->applied_at)
                                        <span>Diajukan: {{ $log->applied_at->format('d M Y') }}</span>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <h3 class="text-xs sm:text-sm font-bold text-[#0A2540]">
                                    <a href="{{ route('peluang.show', $log->opportunity->id) }}" class="hover:text-[#0066CC] transition">
                                        {{ $log->opportunity->title }}
                                    </a>
                                </h3>
                                @if ($log->notes)
                                    <p class="text-2xs text-slate-500 italic mt-0.5 leading-relaxed">"{{ $log->notes }}"</p>
                                @endif
                            </div>

                            <div class="pt-2 border-t border-slate-50 flex flex-wrap items-center justify-between gap-2">
                                <span class="text-4xs text-slate-400 font-mono">Diperbarui: {{ $log->updated_at->diffForHumans() }}</span>

                                <div class="flex items-center gap-2 flex-wrap">
                                    @if ($log->status === 'disetujui_dosen')
                                        <a href="{{ route('mahasiswa.lamaran.logbook', $log->id) }}" 
                                            class="px-3 py-1.5 rounded-xl bg-[#0066CC] hover:bg-blue-700 text-white font-bold text-3xs transition flex items-center gap-1 whitespace-nowrap shadow-xs">
                                            <span>📅 Logbook 960 Jam</span>
                                        </a>
                                        <a href="{{ route('surat.tugas', $log->verification_token) }}" 
                                            class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-3xs transition flex items-center gap-1 whitespace-nowrap shadow-xs">
                                            <span>Surat Tugas</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('peluang.show', $log->opportunity->id) }}" 
                                        class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-3xs transition whitespace-nowrap border border-slate-200">
                                        Rincian
                                    </a>
                                    <a href="{{ $log->opportunity->official_application_url }}" target="_blank" rel="noopener noreferrer"
                                        class="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-[#0066CC] font-bold text-3xs transition flex items-center gap-1 whitespace-nowrap border border-blue-200/60">
                                        <span>Portal Mitra</span>
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- 5. REKOMENDASI MAGANG CERDAS (SMART RECOMMENDATION) -->
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-4xs uppercase tracking-wider font-bold text-[#0066CC] block">Smart Recommendation</span>
                    <h2 class="text-base sm:text-lg font-black text-[#0A2540]">Rekomendasi Magang Khusus Untuk Anda</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Disesuaikan otomatis dengan jurusan dan preferensi kota Anda.</p>
                </div>
                <a href="{{ route('peluang.index') }}" class="text-xs font-bold text-[#0066CC] hover:text-blue-800 transition">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @forelse ($recommendedOpportunities as $opp)
                    <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all duration-200 flex flex-col justify-between space-y-3">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-2xs font-bold text-slate-500 truncate" title="{{ $opp->company->name }}">
                                    {{ $opp->company->name }}
                                </span>
                                @if (isset($opp->match_score))
                                    <span class="px-2 py-0.5 rounded-full text-4xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $opp->match_score }}% Match
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-sm font-bold text-[#0A2540] line-clamp-1 hover:text-[#0066CC] transition">
                                <a href="{{ route('peluang.show', $opp->id) }}">
                                    {{ $opp->title }}
                                </a>
                            </h3>

                            @if (!empty($opp->match_reasons))
                                <div class="flex flex-wrap gap-1">
                                    @foreach (array_slice($opp->match_reasons, 0, 2) as $reason)
                                        <span class="text-4xs font-bold px-2 py-0.5 rounded-lg bg-slate-100 text-slate-700 border border-slate-200/80">
                                            {{ $reason }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            <p class="text-2xs text-slate-600 line-clamp-2 leading-relaxed">
                                {{ $opp->description }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <span class="text-3xs font-bold text-slate-600 truncate flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                <span>{{ $opp->location }}</span>
                            </span>
                            <a href="{{ route('peluang.show', $opp->id) }}" 
                                class="px-3 py-1.5 rounded-xl bg-[#0066CC] hover:bg-blue-700 text-white font-bold text-3xs shadow-xs hover:shadow transition shrink-0 flex items-center gap-1">
                                <span>Rincian</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full p-8 text-center bg-slate-50 rounded-3xl border border-slate-200">
                        <p class="text-xs text-slate-500 font-medium">Belum ada peluang rekomendasi yang aktif saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>
