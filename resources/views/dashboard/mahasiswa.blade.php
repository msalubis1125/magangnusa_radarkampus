<x-app-layout title="Dashboard Mahasiswa — MAGANGNUSA">
    <div class="py-6 sm:py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
        
        <!-- 1. BENTO HERO SECTION: PROFIL MAHASISWA & QUICK ACTION HUB (CANVA PALETTE) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            
            <!-- Bento Card Kiri: Sambutan, Status Kesiapan, & Metrik Akademik (Col 8) -->
            <div class="lg:col-span-8 relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0A2540] via-slate-900 to-[#0A2540] text-white p-6 sm:p-8 shadow-md flex flex-col justify-between">
                <!-- Soft Glow Accent Decoration (Canva Teal/Blue) -->
                <div class="absolute -right-16 -bottom-16 w-72 h-72 bg-[#02A4A8]/15 rounded-full blur-3xl pointer-events-none"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-2 mb-3 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-2xs font-extrabold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>STATUS AKADEMIK: SIAP MAGANG</span>
                        </span>
                        
                        @if ($profile?->program?->institution)
                            <span class="text-2xs text-blue-200 font-medium flex items-center gap-1.5">
                                @if ($profile->program->institution->logo_url)
                                    <img src="{{ $profile->program->institution->logo_url }}" alt="{{ $profile->program->institution->name }}" class="w-4 h-4 object-contain inline-block">
                                @endif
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

                <!-- Academic Snapshot Strip (Canva Clean Metric Bar) -->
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

            <!-- Bento Card Kanan: Quick Action Hub (Col 4) -->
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

        <!-- 2. BENTO STEPPER: 4 LANGKAH MENUJU KONVERSI MBKM (CANVA COLOR PALETTE) -->
        <div class="bg-white p-6 sm:p-7 rounded-3xl border border-slate-200/90 shadow-2xs">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#0066CC]"></span>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-700">
                        Alur Proses Magang Anda
                    </h2>
                </div>
                <span class="text-2xs font-bold text-[#0066CC] bg-blue-50 px-2.5 py-0.5 rounded-full border border-blue-100">
                    Langkah 3 dari 4
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                <!-- Langkah 1 -->
                <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                        ✓
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-xs font-bold text-emerald-950">1. Data Profil</h3>
                        <p class="text-2xs text-emerald-800 mt-0.5 leading-relaxed">NIM, SKS ({{ $profile?->sks_completed }}), dan IPK lengkap.</p>
                    </div>
                </div>

                <!-- Langkah 2 -->
                <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                        ✓
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-xs font-bold text-emerald-950">2. Cek Syarat Kampus</h3>
                        <p class="text-2xs text-emerald-800 mt-0.5 leading-relaxed">Eligibility Lens aktif memeriksa aturan prodi.</p>
                    </div>
                </div>

                <!-- Langkah 3 -->
                <div class="p-4 rounded-2xl bg-blue-50/90 border-2 border-[#0066CC] flex items-start gap-3 shadow-xs">
                    <div class="w-7 h-7 rounded-xl bg-[#0066CC] text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                        3
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-xs font-bold text-[#0A2540]">3. Pilih &amp; Lamar</h3>
                        <p class="text-2xs text-blue-900 mt-0.5 leading-relaxed">Buka situs resmi mitra dan catat status Anda.</p>
                    </div>
                </div>

                <!-- Langkah 4 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-xl bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-xs shrink-0">
                        4
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-xs font-bold text-slate-700">4. Konversi 20 SKS</h3>
                        <p class="text-2xs text-slate-400 mt-0.5 leading-relaxed">Pengakuan akademik resmi setelah diterima.</p>
                    </div>
                </div>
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
                <div class="w-13 h-13 rounded-2xl bg-blue-50 text-[#0066CC] flex items-center justify-center group-hover:bg-[#0066CC] group-hover:text-white transition shrink-0 shadow-2xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                <div class="w-13 h-13 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition shrink-0 shadow-2xs">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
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
                <div class="w-13 h-13 rounded-2xl bg-blue-50 text-[#0066CC] flex items-center justify-center group-hover:bg-[#0066CC] group-hover:text-white transition shrink-0 shadow-2xs">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
            </a>

        </div>

        <!-- 4. REKOMENDASI MAGANG CERDAS (SMART RECOMMENDATION - CANVA CARD STYLE) -->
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

        <!-- 5. BENTO SECTION: PELACAKAN PROSES LAMARAN SAYA -->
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
                        <div class="py-4.5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="min-w-0 flex-1 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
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
                                <h3 class="text-xs sm:text-sm font-bold text-[#0A2540]">
                                    <a href="{{ route('peluang.show', $log->opportunity->id) }}" class="hover:text-[#0066CC] transition">
                                        {{ $log->opportunity->title }}
                                    </a>
                                </h3>
                                @if ($log->notes)
                                    <p class="text-2xs text-slate-500 italic leading-relaxed">"{{ $log->notes }}"</p>
                                @endif
                            </div>

                            <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0">
                                <a href="{{ route('peluang.show', $log->opportunity->id) }}" 
                                    class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition whitespace-nowrap">
                                    Update Status
                                </a>
                                <a href="{{ $log->opportunity->official_application_url }}" target="_blank" rel="noopener noreferrer"
                                    class="px-4 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-[#0066CC] font-bold text-xs transition flex items-center gap-1.5 whitespace-nowrap border border-blue-200/60">
                                    <span>Portal Mitra</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</x-app-layout>