<x-app-layout :title="$opportunity->title . ' — MAGANGNUSA'">
    <div class="py-6 sm:py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Breadcrumb Navigasi (Dribbble Subtle Style) -->
        <nav class="flex text-2xs font-semibold text-slate-500 gap-2 items-center flex-wrap">
            <a href="{{ route('home') }}" class="hover:text-brand-teal-700 transition">Beranda</a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('peluang.index') }}" class="hover:text-brand-teal-700 transition">Katalog Magang</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-800 font-bold truncate max-w-md">{{ $opportunity->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            
            <!-- Kolom Utama: Rincian Peluang, Deskripsi & Persyaratan (Col 8) -->
            <div class="lg:col-span-8 space-y-6">
                
                <!-- Kartu Header Lowongan (Bento Style) -->
                <div class="backdrop-blur-md bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-xs space-y-6">
                    
                    <!-- Panel Status Terpisah (Mitra vs Lowongan) -->
                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Status Kerja Sama -->
                        @if ($opportunity->company->partnership_status === 'terverifikasi')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-2xs font-extrabold bg-emerald-50 text-emerald-800 border border-emerald-200 shadow-2xs">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span>Status Kerjasama: Mitra Terverifikasi Kampus</span>
                            </span>
                        @elseif ($opportunity->company->partnership_status === 'belum_diketahui')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-2xs font-extrabold bg-amber-50 text-amber-800 border border-amber-200 shadow-2xs">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                <span>Status Kerjasama: Belum Diketahui / Mandiri</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-2xs font-extrabold bg-rose-50 text-rose-800 border border-rose-200 shadow-2xs">
                                <span>Status Kerjasama: Kedaluwarsa</span>
                            </span>
                        @endif

                        <!-- Status Lowongan -->
                        @if ($opportunity->status === 'aktif')
                            <span class="px-3 py-1 rounded-full text-2xs font-extrabold bg-blue-50 text-blue-700 border border-blue-200 shadow-2xs">
                                Lowongan Aktif
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-2xs font-extrabold bg-slate-100 text-slate-700 border border-slate-200">
                                Status Lowongan: {{ $opportunity->status_label }}
                            </span>
                        @endif

                        <span class="text-4xs bg-amber-100 text-amber-900 font-extrabold px-2.5 py-0.5 rounded-full border border-amber-200">
                            DATA SIMULASI
                        </span>
                    </div>

                    <!-- Identitas Lowongan & Perusahaan -->
                    <div class="flex items-start gap-4">
                        <div class="w-13 h-13 rounded-2xl bg-brand-navy-950 p-2 text-white font-black text-sm flex items-center justify-center shrink-0 border border-brand-navy-800 shadow-md">
                            {{ strtoupper(substr($opportunity->company->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 leading-tight tracking-tight">
                                {{ $opportunity->title }}
                            </h1>
                            <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                                <span class="font-bold text-slate-800">{{ $opportunity->company->name }}</span>
                                <span>·</span>
                                <span>{{ $opportunity->company->industry }}</span>
                                <span>·</span>
                                <span class="font-mono text-3xs text-slate-400">Diperbarui: {{ $opportunity->updated_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Meta Tags Bento Grid Bar -->
                    <div class="pt-5 border-t border-slate-100 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                        <div class="p-4 bg-slate-50/80 rounded-2xl border border-slate-200/80">
                            <span class="text-4xs uppercase tracking-wider font-extrabold text-slate-400 block">Mode Kerja</span>
                            <span class="font-extrabold text-slate-800 text-xs sm:text-sm mt-1 block">{{ $opportunity->work_mode_label }}</span>
                        </div>
                        <div class="p-4 bg-slate-50/80 rounded-2xl border border-slate-200/80">
                            <span class="text-4xs uppercase tracking-wider font-extrabold text-slate-400 block">Lokasi</span>
                            <span class="font-extrabold text-slate-800 text-xs sm:text-sm mt-1 block truncate" title="{{ $opportunity->location }}">{{ $opportunity->location }}</span>
                        </div>
                        <div class="p-4 bg-slate-50/80 rounded-2xl border border-slate-200/80">
                            <span class="text-4xs uppercase tracking-wider font-extrabold text-slate-400 block">Kuota Penerimaan</span>
                            <span class="font-extrabold text-slate-800 text-xs sm:text-sm mt-1 block">{{ $opportunity->quota }} Mahasiswa</span>
                        </div>
                        <div class="p-4 bg-slate-50/80 rounded-2xl border border-slate-200/80">
                            <span class="text-4xs uppercase tracking-wider font-extrabold text-slate-400 block">Batas Waktu</span>
                            <span class="font-extrabold {{ $opportunity->is_deadline_passed ? 'text-rose-600' : 'text-slate-800' }} text-xs sm:text-sm mt-1 block font-mono">
                                {{ $opportunity->application_deadline->format('d M Y') }}
                            </span>
                        </div>
                    </div>

                    <!-- Cakupan Jurusan Sasaran (Skala Nasional) -->
                    <div class="pt-2">
                        <p class="text-xs font-extrabold text-slate-800 mb-2">Jurusan yang Ditargetkan oleh Mitra Industri:</p>
                        <div class="flex flex-wrap gap-2">
                            @if ($opportunity->is_all_majors)
                                <div class="px-3.5 py-1.5 rounded-xl bg-emerald-50 border border-emerald-300 text-xs font-black text-emerald-900 flex items-center gap-2 shadow-2xs">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span>✨ Terbuka untuk Semua Jurusan (Nasional)</span>
                                </div>
                            @else
                                @php
                                    $uniqueJurusan = $opportunity->programs->map(fn($p) => preg_replace('/\s*\[.*?\]/', '', $p->name))->unique();
                                @endphp
                                @forelse ($uniqueJurusan as $jurusanName)
                                    <div class="px-3.5 py-1.5 rounded-xl bg-brand-navy-50 border border-brand-navy-200 text-xs font-extrabold text-brand-navy-900 flex items-center gap-1.5 shadow-2xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-brand-teal-600"></span>
                                        <span>Jurusan {{ $jurusanName }}</span>
                                    </div>
                                @empty
                                    <span class="text-xs text-slate-500">Terbuka untuk semua Jurusan secara Nasional</span>
                                @endforelse
                            @endif
                        </div>
                    </div>

                </div>

                <!-- Deskripsi Lowongan -->
                <div class="backdrop-blur-md bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-xs space-y-4">
                    <h2 class="text-base sm:text-lg font-black text-slate-900">Deskripsi Posisi & Tanggung Jawab</h2>
                    <div class="text-slate-700 text-xs sm:text-sm leading-relaxed space-y-4">
                        <p>{{ $opportunity->description }}</p>
                    </div>

                    @if ($opportunity->source_note)
                        <div class="mt-6 p-4.5 bg-slate-50/80 rounded-2xl border border-slate-200 text-xs text-slate-600">
                            <span class="font-bold text-slate-800 block mb-0.5">Bukti / Sumber Asal Peluang:</span>
                            <p class="font-mono text-slate-700">{{ $opportunity->source_note }}</p>
                        </div>
                    @endif
                </div>

                <!-- Persyaratan Perusahaan (Dipisahkan secara tegas dari syarat akademik) -->
                <div class="backdrop-blur-md bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-xs space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base sm:text-lg font-black text-slate-900">Persyaratan Kualifikasi Mitra Industri</h2>
                        <span class="text-3xs bg-purple-50 text-purple-700 font-extrabold px-3 py-1 rounded-full border border-purple-200">
                            Syarat Perusahaan
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Persyaratan ini ditetapkan langsung oleh perusahaan mitra dan dievaluasi terpisah dari syarat akademik kampus.
                    </p>

                    <div class="space-y-3 pt-2">
                        @forelse ($opportunity->employerRequirements as $req)
                            <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/60 hover:bg-slate-50 transition flex items-start gap-3.5">
                                <div class="mt-0.5 shrink-0">
                                    @if ($req->is_mandatory)
                                        <span class="inline-block px-2.5 py-0.5 text-4xs font-black rounded-lg bg-rose-100 text-rose-800 border border-rose-200 uppercase tracking-wider">
                                            Wajib
                                        </span>
                                    @else
                                        <span class="inline-block px-2.5 py-0.5 text-4xs font-bold rounded-lg bg-slate-200 text-slate-700 border border-slate-300 uppercase tracking-wider">
                                            Nilai Plus
                                        </span>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">{{ $req->title }}</h3>
                                    @if ($req->description)
                                        <p class="text-2xs text-slate-600 mt-1 leading-relaxed">{{ $req->description }}</p>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic">Belum ada persyaratan teknis khusus yang tercatat.</p>
                        @endforelse
                    </div>
                </div>

            </div>

            <!-- Kolom Samping: Alur 3 Langkah Aksi Mahasiswa (Col 4 - Sticky Bento Stack) -->
            <div class="lg:col-span-4 space-y-6">
                
                <!-- LANGKAH 1: Pemeriksaan Kelayakan Akademik Kampus (Eligibility Lens) -->
                <div class="relative overflow-hidden bg-gradient-to-br from-brand-navy-950 via-slate-900 to-brand-navy-900 text-white p-6 sm:p-7 rounded-3xl border border-brand-navy-800 shadow-md space-y-4">
                    <div class="absolute -right-12 -bottom-12 w-48 h-48 bg-brand-teal-500/15 rounded-full blur-2xl pointer-events-none"></div>

                    <div class="relative z-10 flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-4xs font-black bg-brand-teal-500 text-slate-950 shadow-2xs">
                            LANGKAH 1
                        </span>
                        <span class="text-4xs font-extrabold text-brand-teal-300 uppercase tracking-wider">Cek Syarat Kampus</span>
                    </div>

                    <div class="relative z-10">
                        <h3 class="text-base font-black text-white">Periksa Kelayakan Akademik</h3>
                        <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                            Cek kecocokan semester, SKS lulus, dan IPK Anda terhadap aturan resmi Prodi sebelum mengajukan lamaran ke mitra.
                        </p>
                    </div>

                    @auth
                        @if (auth()->user()->isMahasiswa() && $studentProfile)
                            <!-- Kartu Snapshot Profil -->
                            <div class="relative z-10 p-4 bg-white/10 rounded-2xl border border-white/15 text-xs space-y-1 shadow-2xs backdrop-blur-md">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-300 font-bold text-3xs uppercase tracking-wider">Profil Anda:</span>
                                    <a href="{{ route('mahasiswa.profil.edit') }}" class="text-3xs text-brand-teal-300 font-extrabold hover:underline">Ubah &rarr;</a>
                                </div>
                                <p class="font-extrabold text-white text-xs sm:text-sm">{{ auth()->user()->name }} ({{ $studentProfile->nim }})</p>
                                <p class="text-slate-300 text-2xs font-mono">Semester {{ $studentProfile->semester }} · {{ $studentProfile->sks_completed }} SKS · IPK {{ number_format($studentProfile->gpa, 2) }}</p>
                            </div>

                            <!-- Tombol Cek Kelayakan -->
                            <form action="{{ route('peluang.evaluate', $opportunity->id) }}" method="POST" class="relative z-10">
                                @csrf
                                <button type="submit" 
                                    class="w-full py-3.5 px-4 rounded-2xl bg-gradient-to-r from-brand-teal-600 to-brand-teal-500 hover:from-brand-teal-500 hover:to-brand-teal-400 text-white font-black text-xs shadow-md shadow-brand-navy-950/40 transition-all duration-200 flex items-center justify-center gap-2 border border-brand-teal-400/40">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ $latestEvaluation ? 'Jalankan Ulang Evaluasi' : '✨ Cek Kecocokan Profil Saya' }}</span>
                                </button>
                            </form>

                            <!-- Hasil Evaluasi Terbaru Jika Ada -->
                            @if ($latestEvaluation)
                                <div class="relative z-10 bg-white p-4.5 rounded-2xl border border-slate-200 space-y-3 text-slate-800 shadow-md">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-4xs font-black text-slate-400 uppercase tracking-wider">Hasil Evaluasi:</span>
                                        <span class="px-2.5 py-0.5 rounded-full text-3xs font-black border {{ $latestEvaluation->result_badge_class }}">
                                            {{ $latestEvaluation->result_label }}
                                        </span>
                                    </div>

                                    <p class="text-xs text-slate-800 leading-snug font-bold">
                                        {{ $latestEvaluation->overall_summary }}
                                    </p>

                                    <!-- Butir Alasan Transparan -->
                                    <div class="pt-2 border-t border-slate-100 space-y-1.5">
                                        @foreach ($latestEvaluation->items as $item)
                                            <div class="text-2xs bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                                                <div class="flex items-center justify-between gap-2 mb-0.5">
                                                    <span class="font-extrabold text-slate-900 truncate" title="{{ $item->rule_label }}">{{ $item->rule_label }}</span>
                                                    <span class="shrink-0 font-black {{ $item->result === 'pass' ? 'text-emerald-700' : ($item->result === 'fail' ? 'text-rose-700' : 'text-amber-700') }}">
                                                        {{ strtoupper($item->result) }}
                                                    </span>
                                                </div>
                                                <p class="text-slate-600 text-3xs leading-relaxed">{{ $item->reason }}</p>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="pt-2 text-4xs text-slate-400 flex items-center justify-between font-mono">
                                        <span>Versi: {{ $latestEvaluation->rule_version }}</span>
                                        <span>{{ $latestEvaluation->evaluated_at->format('d M Y H:i') }}</span>
                                    </div>
                                </div>
                            @endif

                        @else
                            <div class="relative z-10 p-3 bg-white/10 rounded-2xl border border-white/15 text-xs text-slate-300">
                                Anda masuk sebagai <strong class="text-white">{{ auth()->user()->role_label }}</strong>.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" 
                            class="relative z-10 w-full py-3 px-4 rounded-2xl bg-white hover:bg-slate-50 text-brand-navy-900 font-extrabold text-xs text-center shadow-xs transition block">
                            Masuk untuk Cek Kelayakan &rarr;
                        </a>
                    @endauth
                </div>

                <!-- LANGKAH 2: Lamar ke Mitra (Jalur Resmi ITB & Portal Mitra) -->
                <div class="backdrop-blur-md bg-white p-6 sm:p-7 rounded-3xl border border-slate-200/90 shadow-xs space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-4xs font-black bg-slate-900 text-white">
                            LANGKAH 2
                        </span>
                        <span class="text-4xs font-bold text-slate-400 uppercase tracking-wider">Lamar ke Mitra</span>
                    </div>

                    <div>
                        <h3 class="text-base font-black text-slate-900">Pendaftaran Resmi Mitra</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Ajukan lamaran langsung melalui sistem kemitraan ITB atau kunjungi portal resmi mitra.
                        </p>
                    </div>

                    @if ($opportunity->is_deadline_passed)
                        <div class="p-3.5 bg-rose-50 text-rose-800 rounded-2xl border border-rose-200 text-xs font-bold text-center">
                            Pendaftaran lowongan ini telah ditutup.
                        </div>
                    @else
                        @auth
                            @if (auth()->user()->isMahasiswa())
                                @if ($applicationLog && in_array($applicationLog->status, [\App\Models\ApplicationLog::STATUS_DIAJUKAN, \App\Models\ApplicationLog::STATUS_REVIEW, \App\Models\ApplicationLog::STATUS_WAWANCARA, \App\Models\ApplicationLog::STATUS_DITERIMA, \App\Models\ApplicationLog::STATUS_APPROVED_DOSEN, \App\Models\ApplicationLog::STATUS_DITOLAK]))
                                    <!-- Status Lamaran Terkini -->
                                    <div class="p-4 rounded-2xl border {{ $applicationLog->status === \App\Models\ApplicationLog::STATUS_DITERIMA || $applicationLog->status === \App\Models\ApplicationLog::STATUS_APPROVED_DOSEN ? 'bg-emerald-50/80 border-emerald-200' : ($applicationLog->status === \App\Models\ApplicationLog::STATUS_WAWANCARA ? 'bg-amber-50/80 border-amber-200' : 'bg-slate-50 border-slate-200') }} space-y-2.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-4xs font-black uppercase tracking-wider text-slate-500 truncate">Status Lamaran Anda</span>
                                            <span class="px-2.5 py-0.5 rounded-full text-3xs font-black border shrink-0 whitespace-nowrap {{ $applicationLog->status_badge_class }}">
                                                {{ $applicationLog->status_label }}
                                            </span>
                                        </div>

                                        <p class="text-2xs font-mono text-slate-600">No. Registrasi: <strong class="text-slate-900">{{ $applicationLog->application_number ?? '-' }}</strong></p>

                                        @if ($applicationLog->status === \App\Models\ApplicationLog::STATUS_WAWANCARA)
                                            <div class="p-3 bg-amber-100/70 rounded-xl text-2xs text-amber-950 space-y-1">
                                                <strong>Undangan Wawancara Mitra:</strong>
                                                <p>Jadwal: {{ $applicationLog->interview_scheduled_at ? $applicationLog->interview_scheduled_at->format('d M Y H:i') : 'Menunggu konfirmasi waktu' }} WIB</p>
                                                @if ($applicationLog->partner_notes)
                                                    <p class="italic text-3xs">"{{ $applicationLog->partner_notes }}"</p>
                                                @endif
                                            </div>
                                        @elseif ($applicationLog->status === \App\Models\ApplicationLog::STATUS_DITERIMA)
                                            <div class="p-3.5 bg-emerald-100 rounded-2xl text-2xs text-emerald-950 space-y-2">
                                                <p class="font-black text-xs">🎉 Selamat! Anda DITERIMA oleh {{ $opportunity->company->name }}.</p>
                                                <p class="text-3xs leading-relaxed">Jadwal magang 24 minggu telah diaudit oleh Gemini AI Scheduler. Silakan minta pengesahan Dosen Pembimbing ITB.</p>
                                                <a href="{{ route('dosen.review', $applicationLog->verification_token) }}" 
                                                    class="block text-center py-2.5 px-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-extrabold text-xs transition shadow-xs">
                                                    Lihat Alur Persetujuan Dosen Pembimbing &rarr;
                                                </a>
                                            </div>
                                        @elseif ($applicationLog->status === \App\Models\ApplicationLog::STATUS_APPROVED_DOSEN)
                                            <div class="p-3.5 bg-emerald-100 rounded-2xl text-2xs text-emerald-950 space-y-2">
                                                <p class="font-black text-xs">✓ Magang Resmi Disetujui Dosen Pembimbing ITB!</p>
                                                <p class="text-3xs font-mono">Surat Tugas: {{ $applicationLog->official_letter_number }}</p>
                                                <a href="{{ route('surat.tugas', $applicationLog->verification_token) }}" 
                                                    class="block text-center py-2.5 px-3 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white font-extrabold text-xs transition shadow-xs">
                                                    Lihat & Cetak Surat Tugas Resmi (E-Signature) 📄
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <!-- Form Lamar Langsung Jalur Resmi ITB -->
                                    <form action="{{ route('mahasiswa.peluang.apply-direct', $opportunity->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                            class="w-full py-3.5 px-4 rounded-2xl bg-brand-navy-900 hover:bg-brand-teal-600 text-white font-black text-xs text-center shadow-md shadow-brand-navy-950/25 transition-all duration-200 flex items-center justify-center gap-2">
                                            <span>🚀 Ajukan Lamaran ke Mitra Ini (Jalur Resmi ITB)</span>
                                        </button>
                                    </form>
                                    <p class="text-4xs text-slate-500 text-center font-medium">
                                        Maksimal 3 lamaran aktif bersamaan. Berkas langsung dipantau oleh HR Mitra & Prodi.
                                    </p>
                                @endif
                            @endif
                        @endauth

                        <a href="{{ $opportunity->official_application_url }}" target="_blank" rel="noopener noreferrer"
                            class="w-full py-3 px-4 rounded-2xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs text-center transition flex items-center justify-center gap-2">
                            <span>Buka Kanal Lamaran Resmi Mitra (Eksternal)</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    @endif

                    @auth
                        @if (auth()->user()->isMahasiswa())
                            <!-- Tombol Simpan / Bookmark -->
                            <form action="{{ route('mahasiswa.peluang.toggle-save', $opportunity->id) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                    class="w-full py-2.5 px-4 rounded-2xl border text-xs font-bold transition flex items-center justify-center gap-2 {{ $isSaved ? 'bg-amber-50 text-amber-800 border-amber-300 hover:bg-amber-100' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100' }}">
                                    @if ($isSaved)
                                        <svg class="w-4 h-4 text-amber-500 fill-current" viewBox="0 0 24 24">
                                            <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                        </svg>
                                        <span>Tersimpan di Daftar Minat (Hapus)</span>
                                    @else
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                        </svg>
                                        <span>Simpan Lowongan Ini</span>
                                    @endif
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>

                @auth
                    @if (auth()->user()->isMahasiswa())
                        <!-- LANGKAH 3: Catat Status Lamaran Mandiri -->
                        <div class="backdrop-blur-md bg-white p-6 sm:p-7 rounded-3xl border border-slate-200/90 shadow-xs space-y-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-4xs font-black bg-blue-600 text-white shrink-0">
                                    LANGKAH 3
                                </span>
                                @if ($applicationLog)
                                    <span class="px-2.5 py-0.5 rounded-full text-3xs font-black border shrink-0 whitespace-nowrap {{ $applicationLog->status_badge_class }}">
                                        {{ $applicationLog->status_label }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-3xs font-bold bg-slate-100 text-slate-600 shrink-0 whitespace-nowrap">
                                        Belum Dicatat
                                    </span>
                                @endif
                            </div>

                            <div>
                                <h3 class="text-base font-black text-slate-900">Catat Perkembangan Anda</h3>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Setelah submit berkas di portal mitra, catat status dan nomor registrasi Anda di sini agar terpantau rapi.
                                </p>
                            </div>

                            <form action="{{ route('mahasiswa.peluang.log-application', $opportunity->id) }}" method="POST" class="space-y-3.5">
                                @csrf
                                <div>
                                    <label for="status" class="block text-3xs font-extrabold uppercase tracking-wider text-slate-700 mb-1">Status Lamaran:</label>
                                    <select name="status" id="status" required class="w-full text-xs rounded-2xl border-slate-200 bg-slate-50/50 hover:bg-white focus:border-brand-teal-500 focus:ring focus:ring-brand-teal-200 font-bold transition">
                                        <option value="belum_melamar" {{ ($applicationLog?->status === 'belum_melamar') ? 'selected' : '' }}>Belum Melamar</option>
                                        <option value="dicatat_mahasiswa" {{ ($applicationLog?->status === 'dicatat_mahasiswa') ? 'selected' : '' }}>Sudah Submit di Portal Mitra</option>
                                        <option value="proses" {{ ($applicationLog?->status === 'proses') ? 'selected' : '' }}>Sedang Proses Seleksi / Interview</option>
                                        <option value="selesai" {{ ($applicationLog?->status === 'selesai') ? 'selected' : '' }}>Selesai / Terkonfirmasi</option>
                                    </select>
                                </div>

                                <div class="grid grid-cols-2 gap-2.5">
                                    <div>
                                        <label for="applied_at" class="block text-4xs font-bold uppercase tracking-wider text-slate-500 mb-1">Tanggal Submit:</label>
                                        <input type="date" name="applied_at" id="applied_at" 
                                            value="{{ old('applied_at', $applicationLog?->applied_at?->format('Y-m-d')) }}"
                                            class="w-full text-xs rounded-2xl border-slate-200 bg-slate-50/50 hover:bg-white focus:border-brand-teal-500 focus:ring focus:ring-brand-teal-200">
                                    </div>
                                    <div>
                                        <label for="application_number" class="block text-4xs font-bold uppercase tracking-wider text-slate-500 mb-1">No. Registrasi / ID:</label>
                                        <input type="text" name="application_number" id="application_number" placeholder="Contoh: REG-101"
                                            value="{{ old('application_number', $applicationLog?->application_number) }}"
                                            class="w-full text-xs rounded-2xl border-slate-200 bg-slate-50/50 hover:bg-white focus:border-brand-teal-500 focus:ring focus:ring-brand-teal-200 font-mono">
                                    </div>
                                </div>

                                <div>
                                    <label for="notes" class="block text-4xs font-bold uppercase tracking-wider text-slate-500 mb-1">Catatan Pribadi Mahasiswa:</label>
                                    <textarea name="notes" id="notes" rows="2" placeholder="Contoh: Sudah mengirim CV, menunggu kabar interview..."
                                        class="w-full text-xs rounded-2xl border-slate-200 bg-slate-50/50 hover:bg-white focus:border-brand-teal-500 focus:ring focus:ring-brand-teal-200">{{ old('notes', $applicationLog?->notes) }}</textarea>
                                </div>

                                <button type="submit" 
                                    class="w-full py-3 px-4 rounded-2xl bg-brand-navy-900 hover:bg-slate-800 text-white font-extrabold text-xs shadow-xs hover:shadow transition-all">
                                    {{ $applicationLog ? 'Perbarui Catatan Lamaran' : 'Simpan Catatan Lamaran' }}
                                </button>
                            </form>

                            <p class="text-4xs text-slate-400 leading-relaxed italic">
                                Catatan ini bersifat mandiri dan tidak menggantikan proses seleksi langsung di situs mitra industri.
                            </p>
                        </div>
                    @endif
                @endauth

                <!-- Pemetaan Geospasial GIS Leaflet Lokasi Kantor / Hub Mitra -->
                @if ($opportunity->latitude && $opportunity->longitude)
                    <div class="backdrop-blur-md bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs space-y-3">
                        <div class="flex items-center justify-between">
                            <h4 class="font-black text-slate-900 text-xs">Lokasi Penugasan (Peta GIS)</h4>
                            <span class="text-4xs font-mono font-extrabold text-brand-navy-800 bg-brand-navy-50 px-2.5 py-0.5 rounded-full border border-brand-navy-200">
                                Leaflet OSM
                            </span>
                        </div>
                        <p class="text-2xs text-slate-600 font-medium">📍 {{ $opportunity->location }}</p>

                        <!-- Leaflet Map Container -->
                        <div class="rounded-2xl overflow-hidden border border-slate-200 relative shadow-2xs">
                            <div id="detail-leaflet-map" style="height: 180px; width: 100%; z-index: 1;"></div>
                        </div>

                        <div class="pt-2 flex items-center justify-between text-4xs font-mono text-slate-500">
                            <span>{{ number_format($opportunity->latitude, 4) }}, {{ number_format($opportunity->longitude, 4) }}</span>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ $opportunity->latitude }},{{ $opportunity->longitude }}" 
                               target="_blank" rel="noopener noreferrer" class="text-brand-teal-700 hover:underline font-extrabold">
                                Petunjuk Arah &rarr;
                            </a>
                        </div>
                    </div>

                    <script>
                        (function() {
                            function initDetailMap() {
                                if (typeof L === 'undefined') {
                                    setTimeout(initDetailMap, 100);
                                    return;
                                }
                                const mapEl = document.getElementById('detail-leaflet-map');
                                if (!mapEl) return;

                                const lat = {{ (float) $opportunity->latitude }};
                                const lng = {{ (float) $opportunity->longitude }};
                                const companyName = @json($opportunity->company->name);
                                const locationText = @json($opportunity->location);

                                const map = L.map(mapEl, {
                                    center: [lat, lng],
                                    zoom: 14,
                                    scrollWheelZoom: false,
                                });

                                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    attribution: '&copy; OpenStreetMap contributors',
                                    maxZoom: 19
                                }).addTo(map);

                                const customIcon = L.divIcon({
                                    className: 'custom-pin-detail',
                                    html: '<div style="background-color: #022B5E; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; border: 3px solid white; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.3); font-weight: bold; font-size: 11px;">🏢</div>',
                                    iconSize: [28, 28],
                                    iconAnchor: [14, 28]
                                });

                                L.marker([lat, lng], { icon: customIcon })
                                    .addTo(map)
                                    .bindPopup('<div style="font-family: inherit; font-size: 12px; line-height: 1.4;"><strong>' + companyName + '</strong><br><span style="font-size:11px; color:#64748b;">📍 ' + locationText + '</span></div>')
                                    .openPopup();
                            }

                            if (document.readyState === 'loading') {
                                document.addEventListener('DOMContentLoaded', initDetailMap);
                            } else {
                                initDetailMap();
                            }
                        })();
                    </script>
                @endif

                <!-- Kontak Resmi & Batasan Hasil -->
                <div class="backdrop-blur-md bg-white p-6 sm:p-7 rounded-3xl border border-slate-200/90 shadow-xs text-xs space-y-3.5">
                    <div>
                        <h4 class="font-extrabold text-slate-900 mb-0.5">Kontak Penanggung Jawab</h4>
                        <p class="text-slate-600">{{ $opportunity->company->contact_person }}</p>
                        <p class="font-mono text-brand-teal-700 mt-0.5 text-2xs font-bold">{{ $opportunity->contact_email ?? $opportunity->company->contact_email }}</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 text-slate-400 text-3xs leading-relaxed">
                        <strong class="text-slate-600 block mb-0.5">Batasan Hasil:</strong>
                        Kesesuaian pada sistem berarti mahasiswa cocok dengan aturan yang tercatat pada tanggal evaluasi. Bukan jaminan izin final kampus atau jaminan diterima perusahaan.
                    </div>
                </div>

            </div>

        </div>

    </div>
</x-app-layout>
