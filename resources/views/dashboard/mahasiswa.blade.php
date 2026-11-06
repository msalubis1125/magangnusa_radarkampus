<x-app-layout title="Dashboard Mahasiswa — MAGANGNUSA">
    <div class="py-6 sm:py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- 1. Banner Sambutan Ramah & Status Kesiapan Mahasiswa -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-900 via-indigo-800 to-slate-900 text-white p-6 sm:p-8 shadow-lg">
            <!-- Dekorasi Latar Belakang Halus -->
            <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-indigo-500/10 rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <div class="flex items-center gap-2 mb-2 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>STATUS AKADEMIK: SIAP MAGANG</span>
                        </span>
                        <span class="text-xs text-indigo-200">
                            {{ $profile?->program?->name ?? 'Sistem Informasi (S1)' }} · {{ $profile?->program?->institution?->name ?? 'UIN Sultan Syarif Kasim Riau' }}
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Halo, {{ $user->name }}! 👋
                    </h1>
                    <p class="text-sm text-indigo-200 mt-1 max-w-2xl leading-relaxed">
                        Selamat datang di portal magang industri. Profil Anda telah siap untuk mencocokkan kualifikasi dengan aturan resmi program studi.
                    </p>

                    <!-- Ringkasan Nilai Akademik Terverifikasi -->
                    <div class="flex items-center gap-4 sm:gap-6 mt-6 pt-6 border-t border-indigo-700/50 flex-wrap">
                        <div>
                            <span class="text-3xs uppercase tracking-wider text-indigo-300 font-semibold block">NIM Mahasiswa</span>
                            <span class="text-sm font-extrabold font-mono text-white mt-0.5 block">{{ $profile?->nim ?? '-' }}</span>
                        </div>
                        <div class="h-8 w-px bg-indigo-700/50 hidden sm:block"></div>
                        <div>
                            <span class="text-3xs uppercase tracking-wider text-indigo-300 font-semibold block">Semester Aktif</span>
                            <span class="text-sm font-extrabold text-white mt-0.5 block">Semester {{ $profile?->semester ?? '-' }}</span>
                        </div>
                        <div class="h-8 w-px bg-indigo-700/50 hidden sm:block"></div>
                        <div>
                            <span class="text-3xs uppercase tracking-wider text-indigo-300 font-semibold block">SKS Lulus</span>
                            <span class="text-sm font-extrabold text-white mt-0.5 block">{{ $profile?->sks_completed ?? '-' }} SKS</span>
                        </div>
                        <div class="h-8 w-px bg-indigo-700/50 hidden sm:block"></div>
                        <div>
                            <span class="text-3xs uppercase tracking-wider text-indigo-300 font-semibold block">IPK Kumulatif</span>
                            <span class="text-sm font-extrabold text-emerald-300 mt-0.5 block">{{ number_format($profile?->gpa ?? 0, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Shortcut Utama -->
                <div class="flex flex-col sm:flex-row md:flex-col gap-2.5 shrink-0">
                    <a href="{{ route('peluang.index') }}" 
                        class="px-5 py-3 rounded-2xl bg-indigo-500 hover:bg-indigo-400 text-white font-bold text-xs shadow-md shadow-indigo-950/40 transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span>Cari Lowongan Magang</span>
                    </a>
                    <a href="{{ route('mahasiswa.profil.edit') }}" 
                        class="px-5 py-2.5 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs transition text-center border border-white/10">
                        Ubah Data Profil
                    </a>
                </div>
            </div>
        </div>

        <!-- 2. Panduan Alur 4 Langkah Menuju Magang (Guided Stepper) -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">
                    Alur Proses Magang Anda
                </h2>
                <span class="text-2xs font-semibold text-indigo-600">Langkah 3 dari 4</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Langkah 1 -->
                <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200/80 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center font-bold text-xs shrink-0">
                        ✓
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-xs font-bold text-emerald-950">1. Data Profil</h3>
                        <p class="text-2xs text-emerald-800 mt-0.5 leading-relaxed">NIM, SKS ({{ $profile?->sks_completed }}), dan IPK lengkap.</p>
                    </div>
                </div>

                <!-- Langkah 2 -->
                <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200/80 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center font-bold text-xs shrink-0">
                        ✓
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-xs font-bold text-emerald-950">2. Cek Syarat Kampus</h3>
                        <p class="text-2xs text-emerald-800 mt-0.5 leading-relaxed">Eligibility Lens aktif memeriksa aturan prodi.</p>
                    </div>
                </div>

                <!-- Langkah 3 -->
                <div class="p-4 rounded-2xl bg-indigo-50 border-2 border-indigo-400 flex items-start gap-3 shadow-xs">
                    <div class="w-7 h-7 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold text-xs shrink-0">
                        3
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-xs font-bold text-indigo-950">3. Pilih & Lamar</h3>
                        <p class="text-2xs text-indigo-800 mt-0.5 leading-relaxed">Buka situs resmi mitra dan catat status Anda.</p>
                    </div>
                </div>

                <!-- Langkah 4 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-xs shrink-0">
                        4
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-xs font-bold text-slate-700">4. Konversi 20 SKS</h3>
                        <p class="text-2xs text-slate-400 mt-0.5 leading-relaxed">Pengakuan akademik resmi setelah diterima.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Kartu Statistik & Akses Cepat (Quick Action Cards) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            
            <a href="{{ route('peluang.index') }}" 
                class="group p-5 rounded-3xl bg-white border border-slate-200 hover:border-indigo-400 hover:shadow-md transition flex items-center justify-between">
                <div>
                    <span class="text-2xs font-bold uppercase tracking-wider text-slate-400 block">Jelajahi Peluang</span>
                    <h3 class="text-lg font-extrabold text-slate-900 group-hover:text-indigo-600 transition mt-1">Cari Lowongan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Filter kota, WFH/Hybrid, dan prodi</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </a>

            <a href="{{ route('mahasiswa.lamaran.index') }}" 
                class="group p-5 rounded-3xl bg-white border border-slate-200 hover:border-amber-400 hover:shadow-md transition flex items-center justify-between">
                <div>
                    <span class="text-2xs font-bold uppercase tracking-wider text-slate-400 block">Peluang Tersimpan</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <h3 class="text-2xl font-black text-slate-900 group-hover:text-amber-600 transition">{{ $savedCount }}</h3>
                        <span class="text-xs text-slate-500 font-medium">tersimpan</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Tinjau kembali favorit Anda</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition shrink-0">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                    </svg>
                </div>
            </a>

            <a href="{{ route('mahasiswa.lamaran.index') }}" 
                class="group p-5 rounded-3xl bg-white border border-slate-200 hover:border-blue-400 hover:shadow-md transition flex items-center justify-between">
                <div>
                    <span class="text-2xs font-bold uppercase tracking-wider text-slate-400 block">Status Lamaran</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <h3 class="text-2xl font-black text-blue-600">{{ $applicationLogsCount }}</h3>
                        <span class="text-xs text-slate-500 font-medium">sedang dilacak</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Pantau progres seleksi mitra</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
            </a>

        </div>

        <!-- 4. Lowongan Rekomendasi Khusus Berbasis AI / Smart Match -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-3xs font-mono font-bold text-purple-700 bg-purple-50 px-2.5 py-0.5 rounded-full border border-purple-200">
                            Smart Recommendation
                        </span>
                        <h2 class="text-lg font-bold text-slate-900">⭐ Rekomendasi Magang Khusus Untuk Anda</h2>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Dicocokkan otomatis berdasarkan jurusan, ambang batas 20 SKS, domisili, dan portofolio karier Anda.</p>
                </div>
                <a href="{{ route('peluang.index') }}" class="text-xs font-bold text-indigo-600 hover:underline flex items-center gap-1">
                    <span>Lihat Semua Katalog</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @forelse ($recommendedOpportunities as $opp)
                    <div class="p-5 rounded-3xl border border-slate-200 hover:border-indigo-400 hover:shadow-md transition bg-white flex flex-col justify-between space-y-3">
                        <div>
                            <div class="flex items-center justify-between gap-1.5 mb-2">
                                <span class="px-2 py-0.5 rounded-full text-3xs font-extrabold bg-purple-100 text-purple-800 border border-purple-200">
                                    ⭐ Match {{ $opp->match_score ?? 85 }}%
                                </span>
                                <span class="text-4xs text-slate-400 font-medium whitespace-nowrap">
                                    Batas: {{ $opp->application_deadline ? $opp->application_deadline->format('d M') : 'Terbuka' }}
                                </span>
                            </div>

                            <p class="text-2xs text-slate-500 font-semibold truncate">{{ $opp->company->name }}</p>
                            <h3 class="text-xs sm:text-sm font-extrabold text-slate-900 line-clamp-1 mt-0.5">
                                <a href="{{ route('peluang.show', $opp->id) }}" class="hover:text-indigo-600">
                                    {{ $opp->title }}
                                </a>
                            </h3>

                            @if (!empty($opp->match_reasons))
                                <div class="flex flex-wrap gap-1 mt-2.5">
                                    @foreach (array_slice($opp->match_reasons, 0, 2) as $reason)
                                        <span class="text-4xs font-semibold px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200">
                                            {{ $reason }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            <p class="text-2xs text-slate-500 line-clamp-2 mt-2 leading-relaxed">
                                {{ $opp->description }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                            <span class="text-3xs font-bold text-slate-700 truncate">
                                📍 {{ $opp->location }}
                            </span>
                            <a href="{{ route('peluang.show', $opp->id) }}" 
                                class="px-3 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-3xs shadow-xs transition shrink-0">
                                Rincian &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full p-8 text-center bg-slate-50 rounded-2xl border border-slate-150">
                        <p class="text-xs text-slate-500">Belum ada peluang rekomendasi yang aktif saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- 5. Status Lamaran Aktif Mahasiswa (Timeline Singkat) -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Pelacakan Proses Lamaran Saya</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Catatan perkembangan mandiri Anda setelah mendaftar di situs mitra industri.</p>
                </div>
                <a href="{{ route('mahasiswa.lamaran.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                    Kelola Semua Lamaran &rarr;
                </a>
            </div>

            @if ($applicationLogs->isEmpty())
                <div class="p-8 text-center bg-slate-50 rounded-2xl border border-slate-150">
                    <div class="w-10 h-10 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold text-slate-700">Belum ada lamaran yang dicatat</p>
                    <p class="text-2xs text-slate-400 mt-0.5 max-w-sm mx-auto">Setelah membuka portal mitra dan mendaftar, catat status Anda di halaman detail lowongan.</p>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($applicationLogs as $log)
                        <div class="py-4 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="min-w-0 flex-1 space-y-1">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="px-2.5 py-0.5 rounded-full text-2xs font-bold border {{ $log->status_badge_class }} whitespace-nowrap">
                                        {{ $log->status_label }}
                                    </span>
                                    <span class="text-2xs text-slate-400">·</span>
                                    <span class="text-2xs font-semibold text-slate-600">{{ $log->opportunity->company->name }}</span>
                                    @if ($log->application_number)
                                        <span class="text-3xs font-mono bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded whitespace-nowrap">ID: {{ $log->application_number }}</span>
                                    @endif
                                </div>
                                <h3 class="text-sm font-bold text-slate-900">
                                    <a href="{{ route('peluang.show', $log->opportunity->id) }}" class="hover:text-indigo-600">
                                        {{ $log->opportunity->title }}
                                    </a>
                                </h3>
                                @if ($log->notes)
                                    <p class="text-2xs text-slate-500 mt-1 italic leading-relaxed">"{{ $log->notes }}"</p>
                                @endif
                            </div>

                            <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0">
                                <a href="{{ route('peluang.show', $log->opportunity->id) }}" 
                                    class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition whitespace-nowrap">
                                    Update Status
                                </a>
                                <a href="{{ $log->opportunity->official_application_url }}" target="_blank" rel="noopener noreferrer"
                                    class="px-3.5 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold text-xs transition flex items-center gap-1.5 whitespace-nowrap">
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
