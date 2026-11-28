<x-app-layout title="Smart Schedule 24 Minggu & Logbook 960 Jam — MAGANGNUSA">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8" x-data="{ openLogModal: false }">

        <!-- ==================================================== -->
        <!-- 1. BREADCRUMB & HEADER JUDUL                         -->
        <!-- ==================================================== -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <nav class="flex text-xs text-slate-500 mb-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-2">
                        <li><a href="{{ route('home') }}" class="hover:text-[#0066CC]">Beranda</a></li>
                        <li><span class="text-slate-300">/</span></li>
                        @if ($isCompanyMentor ?? false)
                            <li><a href="{{ route('perusahaan.pelamar.index') }}" class="hover:text-[#0066CC]">Pelamar Masuk</a></li>
                            <li><span class="text-slate-300">/</span></li>
                            <li class="text-slate-900 font-bold">{{ $application->user->name }}</li>
                        @else
                            <li><a href="{{ route('mahasiswa.dashboard') }}" class="hover:text-[#0066CC]">Dashboard</a></li>
                            <li><span class="text-slate-300">/</span></li>
                            <li><a href="{{ route('mahasiswa.lamaran.index') }}" class="hover:text-[#0066CC]">Pelacak Lamaran</a></li>
                        @endif
                        <li><span class="text-slate-300">/</span></li>
                        <li class="text-slate-900 font-bold">Smart Schedule &amp; Logbook 960 Jam</li>
                    </ol>
                </nav>
                <div class="flex items-center gap-3 flex-wrap">
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                        Smart Schedule 24 Minggu &amp; Logbook 960 Jam
                    </h1>
                    <span class="px-3 py-1 rounded-full text-3xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300">
                        MBKM 20 SKS Standar SN-Dikti
                    </span>
                    @if ($isCompanyMentor ?? false)
                        <span class="px-3 py-1 rounded-full text-3xs font-extrabold bg-blue-100 text-[#0066CC] border border-blue-300">
                            Mode Mentor Industri
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Instrumen verifikasi 3-pihak (Mahasiswa, Mentor Industri, dan Dosen Pembimbing ITB) berlandaskan <strong>Permendikbud No. 3/2020</strong> dan bukti audit <strong>Super Tax Deduction 200% (PMK 128/2019)</strong>.
                </p>
            </div>

            <!-- Tombol Aksi Cepat Header -->
            <div class="flex items-center gap-3 shrink-0">
                @if ($isCompanyMentor ?? false)
                    <a href="{{ route('perusahaan.pelamar.index') }}"
                        class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-xs transition flex items-center gap-2">
                        <span>&larr; Kembali ke Pelamar</span>
                    </a>
                @endif

                <a href="{{ route('mahasiswa.lamaran.logbook.cetak', $application->id) }}" target="_blank"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-xs transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Dossier PMK 128</span>
                </a>

                @if (!($isCompanyMentor ?? false))
                    <button @click="openLogModal = true" type="button"
                        class="px-5 py-2.5 rounded-xl bg-[#0066CC] hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-600/20 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>+ Catat Logbook Minggu Ini</span>
                    </button>
                @endif
            </div>
        </div>

        @if (session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- ==================================================== -->
        <!-- 2. BENTO CARDS: METER AKUMULASI 960 JAM & METRIK     -->
        <!-- ==================================================== -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

            <!-- Card Utama (Col 7): Progress Akumulasi 960 Jam -->
            <div class="md:col-span-7 bg-[#0A2540] text-white p-6 sm:p-8 rounded-3xl shadow-xl border border-slate-800 flex flex-col justify-between space-y-6">
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-3xs uppercase tracking-wider font-extrabold text-[#02A4A8]">Akumulasi Beban Magang Riil</span>
                        <span class="text-3xs font-mono font-bold text-[#FABF01] bg-[#FABF01]/10 px-2 py-0.5 rounded border border-[#FABF01]/30">
                            {{ $metrics['rhythm_status'] }}
                        </span>
                    </div>
                    <div class="flex items-baseline gap-3">
                        <span class="text-4xl sm:text-5xl font-black text-white tracking-tight">
                            {{ $metrics['approved_hours'] }}
                        </span>
                        <span class="text-base text-slate-300 font-mono">
                            / {{ $metrics['target_hours'] }} Jam ({{ $metrics['progress_percentage'] }}%)
                        </span>
                    </div>
                    <p class="text-xs text-slate-300">
                        Posisi: <strong>{{ $application->opportunity->title }}</strong> · {{ $application->opportunity->company->name }}
                    </p>
                </div>

                <!-- Wide Progress Bar -->
                <div class="space-y-2">
                    <div class="h-3 w-full bg-white/10 rounded-full overflow-hidden p-0.5">
                        <div class="h-full bg-gradient-to-r from-[#02A4A8] to-emerald-400 rounded-full transition-all duration-700"
                            style="width: {{ max(4, $metrics['progress_percentage']) }}%"></div>
                    </div>
                    <div class="flex items-center justify-between text-3xs font-mono text-slate-400">
                        <span>Minggu Berjalan: ke-{{ $metrics['current_week'] }} (Fase Aktif)</span>
                        <span>Ekuivalensi: <strong class="text-emerald-400 font-bold">{{ $metrics['sks_equivalent'] }} SKS</strong> / 20 SKS</span>
                    </div>
                </div>

                <!-- 3 Breakdown Mini Metrics -->
                <div class="pt-4 border-t border-white/10 grid grid-cols-3 gap-3 text-center font-mono">
                    <div class="p-2.5 rounded-2xl bg-white/5 border border-white/10">
                        <span class="text-4xs text-slate-400 uppercase tracking-wider block font-sans">Terverifikasi Mentor</span>
                        <strong class="text-sm text-emerald-400 font-extrabold">{{ $metrics['approved_hours'] }} Jam</strong>
                    </div>
                    <div class="p-2.5 rounded-2xl bg-white/5 border border-white/10">
                        <span class="text-4xs text-slate-400 uppercase tracking-wider block font-sans">Tervalidasi Dosen</span>
                        <strong class="text-sm text-blue-400 font-extrabold">{{ $metrics['validated_hours'] }} Jam</strong>
                    </div>
                    <div class="p-2.5 rounded-2xl bg-white/5 border border-white/10">
                        <span class="text-4xs text-slate-400 uppercase tracking-wider block font-sans">Sisa Target</span>
                        <strong class="text-sm text-[#FABF01] font-extrabold">{{ $metrics['remaining_hours'] }} Jam</strong>
                    </div>
                </div>
            </div>

            <!-- Card Pendamping (Col 5): Tata Kelola Legal & Insentif Pajak -->
            <div class="md:col-span-5 bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-2xs flex flex-col justify-between space-y-5">
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <h3 class="text-xs font-black uppercase tracking-wider text-slate-900">
                            Kepatuhan Statuter &amp; PMK 128
                        </h3>
                    </div>

                    <div class="space-y-2.5 text-xs text-slate-600">
                        <div class="flex items-start gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-200">
                            <span class="text-base">🏛️</span>
                            <div>
                                <span class="text-4xs uppercase tracking-wider text-slate-400 block font-bold">Surat Tugas Resmi:</span>
                                <strong class="text-slate-900 font-mono text-3xs">{{ $application->official_letter_number ?? 'Belum Terbit' }}</strong>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-200">
                            <span class="text-base">👨‍🏫</span>
                            <div>
                                <span class="text-4xs uppercase tracking-wider text-slate-400 block font-bold">Dosen Pembimbing Akademik:</span>
                                <strong class="text-slate-900">{{ $application->supervisor->name ?? 'Dr. Ir. Pembimbing STEI ITB' }}</strong>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5 p-3 rounded-2xl bg-emerald-50/60 border border-emerald-200">
                            <span class="text-base">💰</span>
                            <div>
                                <span class="text-4xs uppercase tracking-wider text-emerald-800 block font-bold">Super Tax Deduction 200%:</span>
                                <span class="text-emerald-900 font-semibold text-3xs leading-relaxed">
                                    Catatan logbook mingguan memenuhi syarat pengurangan penghasilan bruto PMK 128.
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-3xs text-slate-500 font-mono">
                    <span>Segel Dokumen:</span>
                    <span class="text-emerald-700 font-bold">SHA-256 TAMPER-EVIDENT</span>
                </div>
            </div>
        </div>

        <!-- ==================================================== -->
        <!-- 3. SMART SCHEDULE 24 MINGGU (GANTT 5-PHASE STEPPER)  -->
        <!-- ==================================================== -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-base font-black text-slate-900 tracking-tight flex items-center gap-2">
                        <span>Peta Milestone 24 Minggu (Audit Kalender Gemini AI)</span>
                        <span class="text-3xs font-mono px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold">5 Fase Terstruktur</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Tahapan kerja terstandarisasi untuk menjamin penguasaan kompetensi CPL program studi.</p>
                </div>
                <span class="text-3xs font-mono font-bold text-slate-500">
                    Target: 24 Minggu · 960 Jam
                </span>
            </div>

            <!-- Stepper Visualizer 5 Fase -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                
                <!-- Fase 1: Weeks 1-4 (Completed) -->
                <div class="p-4 rounded-2xl border-2 border-emerald-500 bg-emerald-50/40 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-4xs font-mono font-extrabold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded">Minggu 1-4</span>
                        <span class="text-xs">✅</span>
                    </div>
                    <h4 class="text-xs font-black text-slate-900">Fase 1: Onboarding &amp; Arsitektur</h4>
                    <p class="text-3xs text-slate-600 leading-relaxed">Setup lingkungan dev, pemahaman domain bisnis &amp; audit keamanan UU PDP.</p>
                    <div class="pt-2 border-t border-emerald-200 text-4xs font-mono font-bold text-emerald-800">
                        160 Jam · TERVERIFIKASI
                    </div>
                </div>

                <!-- Fase 2: Weeks 5-10 (Active) -->
                <div class="p-4 rounded-2xl border-2 border-[#0066CC] bg-blue-50/50 space-y-2 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-4xs font-mono font-extrabold text-blue-800 bg-blue-100 px-2 py-0.5 rounded">Minggu 5-10</span>
                        <span class="inline-flex items-center gap-1 text-4xs font-extrabold text-[#0066CC]">
                            <span class="w-2 h-2 rounded-full bg-[#0066CC] animate-pulse"></span>
                            <span>🔄</span>
                        </span>
                    </div>
                    <h4 class="text-xs font-black text-[#0066CC]">Fase 2: Core Engineering</h4>
                    <p class="text-3xs text-slate-600 leading-relaxed">Implementasi service API, migrasi basis data, dan automated testing.</p>
                    <div class="pt-2 border-t border-blue-200 text-4xs font-mono font-bold text-blue-800">
                        160 / 240 Jam · AKTIF
                    </div>
                </div>

                <!-- Fase 3: Weeks 11-16 (Upcoming) -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50 space-y-2 opacity-80">
                    <div class="flex items-center justify-between">
                        <span class="text-4xs font-mono font-bold text-slate-500 bg-slate-200 px-2 py-0.5 rounded">Minggu 11-16</span>
                        <span class="text-xs text-slate-400">⏳</span>
                    </div>
                    <h4 class="text-xs font-bold text-slate-800">Fase 3: Integrasi &amp; Midterm</h4>
                    <p class="text-3xs text-slate-500 leading-relaxed">Integrasi sistem pihak ketiga &amp; evaluasi kemajuan dosen pembimbing.</p>
                    <div class="pt-2 border-t border-slate-200 text-4xs font-mono text-slate-400">
                        Target 240 Jam
                    </div>
                </div>

                <!-- Fase 4: Weeks 17-20 (Upcoming) -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50 space-y-2 opacity-80">
                    <div class="flex items-center justify-between">
                        <span class="text-4xs font-mono font-bold text-slate-500 bg-slate-200 px-2 py-0.5 rounded">Minggu 17-20</span>
                        <span class="text-xs text-slate-400">⏳</span>
                    </div>
                    <h4 class="text-xs font-bold text-slate-800">Fase 4: Optimasi &amp; Audit</h4>
                    <p class="text-3xs text-slate-500 leading-relaxed">Stress testing, profiling beban tinggi, dan deployment pipeline CI/CD.</p>
                    <div class="pt-2 border-t border-slate-200 text-4xs font-mono text-slate-400">
                        Target 160 Jam
                    </div>
                </div>

                <!-- Fase 5: Weeks 21-24 (Upcoming) -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50 space-y-2 opacity-80">
                    <div class="flex items-center justify-between">
                        <span class="text-4xs font-mono font-bold text-slate-500 bg-slate-200 px-2 py-0.5 rounded">Minggu 21-24</span>
                        <span class="text-xs text-slate-400">⏳</span>
                    </div>
                    <h4 class="text-xs font-bold text-slate-800">Fase 5: Capstone &amp; Konversi</h4>
                    <p class="text-3xs text-slate-500 leading-relaxed">Laporan akhir magang, sidang MBKM, dan penutupan nilai ke SIAKAD.</p>
                    <div class="pt-2 border-t border-slate-200 text-4xs font-mono text-slate-400">
                        Target 160 Jam
                    </div>
                </div>

            </div>
        </div>

        <!-- ==================================================== -->
        <!-- 4. FEED LOGBOOK MINGGUAN (TRI-PARTY VERIFIABLE)      -->
        <!-- ==================================================== -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="text-base font-black text-slate-900 tracking-tight">
                        Riwayat Logbook Aktivitas &amp; Pengesahan 3 Pihak
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Daftar mutasi mingguan lengkap dengan bukti artefak kerja, rating supervisi mentor industri, dan validasi CPL dosen.
                    </p>
                </div>
                <span class="text-3xs font-mono font-bold text-slate-700 bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200">
                    {{ $logbooks->count() }} Entri Tercatat · {{ $metrics['approved_hours'] }} Jam Terkunci
                </span>
            </div>

            @if ($logbooks->isEmpty())
                <div class="p-12 text-center text-slate-500">
                    <p class="text-xs">Belum ada entri logbook yang dicatat. Klik tombol <strong>+ Catat Logbook Minggu Ini</strong> untuk memulai pengisian.</p>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($logbooks as $log)
                        <div class="p-6 sm:p-8 hover:bg-slate-50/70 transition space-y-4">
                            
                            <!-- Header Bar Entri Logbook -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <span class="px-3 py-1 rounded-full text-3xs font-mono font-black bg-[#0A2540] text-white">
                                        Minggu ke-{{ $log->week_number }}
                                    </span>
                                    <span class="text-xs text-slate-400">•</span>
                                    <span class="text-xs font-mono text-slate-600 font-bold">{{ $log->activity_date->format('d M Y') }}</span>
                                    <span class="text-xs text-slate-400">•</span>
                                    <span class="text-3xs font-extrabold text-[#0066CC] bg-blue-50 px-2.5 py-0.5 rounded-md border border-blue-200">
                                        {{ $log->hours_spent }} Jam Kerja
                                    </span>
                                    <span class="text-3xs text-slate-500 font-medium">({{ $log->phase_milestone }})</span>
                                </div>

                                <!-- Status Badges 3 Pihak -->
                                <div class="flex items-center gap-2 flex-wrap">
                                    @if ($log->mentor_status === 'approved')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-4xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                            <span>✓ Disetujui Mentor</span>
                                            @if ($log->mentor_rating)
                                                <span>({{ str_repeat('⭐', $log->mentor_rating) }})</span>
                                            @endif
                                        </span>
                                    @elseif ($log->mentor_status === 'revision_requested')
                                        <span class="px-2.5 py-1 rounded-full text-4xs font-extrabold bg-amber-100 text-amber-800 border border-amber-300">
                                            ⚠️ Perlu Revisi
                                        </span>
                                    @else
                                        @if ($isCompanyMentor ?? false)
                                            <form method="POST" action="{{ route('perusahaan.pelamar.logbook.approve', [$application->id, $log->id]) }}" class="inline-block">
                                                @csrf
                                                <input type="hidden" name="mentor_rating" value="5">
                                                <input type="hidden" name="mentor_feedback" value="Aktivitas dan deliverable teknis minggu ini telah diverifikasi dan disetujui sesuai target sprint industri.">
                                                <button type="submit" class="px-2.5 py-1 rounded-full text-4xs font-bold bg-[#0066CC] hover:bg-blue-700 text-white transition shadow-2xs">
                                                    ✓ Setujui Mentor (5⭐)
                                                </button>
                                            </form>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-4xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                                ⏳ Menunggu Mentor
                                            </span>
                                        @endif
                                    @endif

                                    @if ($log->supervisor_status === 'validated')
                                        <span class="px-2.5 py-1 rounded-full text-4xs font-extrabold bg-indigo-100 text-indigo-800 border border-indigo-300">
                                            🎓 Valid CPL Dosen ITB
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-4xs font-medium bg-slate-100 text-slate-500 border border-slate-200">
                                            Dosen Pending
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Judul & Uraian Aktivitas -->
                            <div class="space-y-1.5">
                                <h4 class="text-sm sm:text-base font-black text-slate-900 tracking-tight">
                                    {{ $log->activity_title }}
                                </h4>
                                <p class="text-xs text-slate-700 leading-relaxed max-w-4xl">
                                    {{ $log->activity_description }}
                                </p>
                            </div>

                            <!-- Tautan Artefak & Tags Kompetensi -->
                            <div class="flex flex-wrap items-center gap-3 text-3xs pt-1">
                                @if ($log->artifact_url)
                                    <a href="{{ $log->artifact_url }}" target="_blank" rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold transition border border-slate-200">
                                        <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                        <span>Tautan Bukti Artefak / PR Repository &rarr;</span>
                                    </a>
                                @endif

                                @if (!empty($log->competency_tags))
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        @foreach ($log->competency_tags as $tag)
                                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-mono text-4xs border border-slate-200">
                                                #{{ $tag }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Catatan Evaluasi Mentor & Dosen -->
                            @if ($log->mentor_feedback || $log->supervisor_feedback)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 text-2xs">
                                    @if ($log->mentor_feedback)
                                        <div class="p-3 rounded-2xl bg-emerald-50/70 border border-emerald-200 text-emerald-950">
                                            <span class="text-4xs font-bold text-emerald-800 block uppercase tracking-wider">Supervisi Mentor Industri:</span>
                                            <p class="mt-0.5 leading-relaxed">{{ $log->mentor_feedback }}</p>
                                        </div>
                                    @endif

                                    @if ($log->supervisor_feedback)
                                        <div class="p-3 rounded-2xl bg-indigo-50/70 border border-indigo-200 text-indigo-950">
                                            <span class="text-4xs font-bold text-indigo-800 block uppercase tracking-wider">Validasi Dosen STEI ITB:</span>
                                            <p class="mt-0.5 leading-relaxed">{{ $log->supervisor_feedback }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Segel Kriptografis SHA-256 Tamper-Evident -->
                            @if ($log->hash_sha256)
                                <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-4xs font-mono text-slate-400">
                                    <div class="flex items-center gap-2 truncate max-w-xl">
                                        <span class="text-slate-500 font-bold font-sans">Segel SHA-256:</span>
                                        <span class="text-emerald-700 truncate select-all">{{ $log->hash_sha256 }}</span>
                                    </div>
                                    <button type="button" onclick="navigator.clipboard.writeText('{{ $log->hash_sha256 }}'); alert('Segel SHA-256 disalin!');"
                                        class="hover:text-slate-700 font-sans font-bold text-slate-500">
                                        Salin
                                    </button>
                                </div>
                            @endif

                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- ==================================================== -->
        <!-- 5. MODAL FORM: CATAT LOGBOOK MINGGU INI              -->
        <!-- ==================================================== -->
        <div x-show="openLogModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div @click.away="openLogModal = false" class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl border border-slate-200 space-y-6 animate-scale-up">
                
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="text-lg font-black text-slate-900 tracking-tight">Catat Logbook Mingguan Baru</h3>
                        <p class="text-xs text-slate-500">Target mingguan: 40 jam kerja riil (ekuivalensi 20 SKS).</p>
                    </div>
                    <button @click="openLogModal = false" type="button" class="text-slate-400 hover:text-slate-600 text-xl font-bold">
                        &times;
                    </button>
                </div>

                <form method="POST" action="{{ route('mahasiswa.lamaran.logbook.store', $application->id) }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-2xs font-extrabold text-slate-700 mb-1">Minggu ke-</label>
                            <input type="number" name="week_number" min="1" max="24" value="{{ $metrics['current_week'] }}" required
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono font-bold focus:ring-2 focus:ring-[#0066CC]">
                        </div>
                        <div>
                            <label class="block text-2xs font-extrabold text-slate-700 mb-1">Tanggal</label>
                            <input type="date" name="activity_date" value="{{ date('Y-m-d') }}" required
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#0066CC]">
                        </div>
                        <div>
                            <label class="block text-2xs font-extrabold text-slate-700 mb-1">Durasi Jam</label>
                            <input type="number" name="hours_spent" min="1" max="40" value="40" required
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-mono font-bold focus:ring-2 focus:ring-[#0066CC]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-2xs font-extrabold text-slate-700 mb-1">Judul Tugas / Fitur Utama</label>
                        <input type="text" name="activity_title" placeholder="Misal: Pengembangan Modul Telemetri API &amp; Webhook" required
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#0066CC]">
                    </div>

                    <div>
                        <label class="block text-2xs font-extrabold text-slate-700 mb-1">Uraian Rinci Aktivitas &amp; Metodologi</label>
                        <textarea name="activity_description" rows="4" placeholder="Jelaskan secara teknis tugas yang Anda selesaikan, tantangan yang dihadapi, dan hasil pengujian yang didapatkan..." required
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#0066CC] leading-relaxed"></textarea>
                    </div>

                    <div>
                        <label class="block text-2xs font-extrabold text-slate-700 mb-1">Tautan Bukti Artefak (Opsional)</label>
                        <input type="url" name="artifact_url" placeholder="https://github.com/.../pull/12 atau tautan Figma"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#0066CC]">
                    </div>

                    <div>
                        <label class="block text-2xs font-extrabold text-slate-700 mb-1">Tag Kompetensi (Pisahkan dengan koma)</label>
                        <input type="text" name="competency_tags_raw" placeholder="REST API, PostgreSQL, Unit Testing"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-[#0066CC]">
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button @click="openLogModal = false" type="button" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#0066CC] hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-600/20 transition">
                            Simpan &amp; Teruskan ke Mentor
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</x-app-layout>
