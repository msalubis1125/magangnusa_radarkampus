<x-app-layout title="Kelola Pelamar Magang — Perusahaan">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Header -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-full text-3xs font-extrabold bg-brand-corporate-50 text-brand-corporate-700 border border-brand-corporate-200 uppercase tracking-wider">
                        {{ $company->name }}
                    </span>
                    <span class="text-3xs bg-emerald-100 text-emerald-800 font-extrabold px-2.5 py-0.5 rounded-full border border-emerald-200">
                        Mitra Resmi Kampus
                    </span>
                </div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Daftar Pelamar Magang Masuk</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Kelola seleksi kandidat mahasiswa ITB, jadwalkan wawancara, dan konfirmasi penerimaan magang industri.
                </p>
            </div>
            <a href="{{ route('perusahaan.peluang.create') }}" 
                class="px-5 py-2.5 rounded-2xl bg-brand-corporate-600 hover:bg-brand-corporate-700 text-white font-extrabold text-xs shadow-md shadow-brand-corporate-600/20 transition flex items-center gap-2 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Pasang Lowongan Baru</span>
            </a>
        </div>

        <!-- 4 Kartu Metrik Ringkas Bento -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs hover:-translate-y-0.5 hover:shadow-md transition">
                <span class="text-3xs font-extrabold uppercase tracking-wider text-slate-400 block">Total Pelamar</span>
                <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $stats['total'] }}</span>
            </div>
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs hover:-translate-y-0.5 hover:shadow-md transition">
                <span class="text-3xs font-extrabold uppercase tracking-wider text-blue-600 block">Perlu Ditinjau</span>
                <span class="text-2xl font-black text-blue-600 mt-1 block">{{ $stats['diajukan'] }}</span>
            </div>
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs hover:-translate-y-0.5 hover:shadow-md transition">
                <span class="text-3xs font-extrabold uppercase tracking-wider text-purple-600 block">Tahap Wawancara</span>
                <span class="text-2xl font-black text-purple-600 mt-1 block">{{ $stats['wawancara'] }}</span>
            </div>
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs hover:-translate-y-0.5 hover:shadow-md transition">
                <span class="text-3xs font-extrabold uppercase tracking-wider text-emerald-600 block">Diterima / Resmi</span>
                <span class="text-2xl font-black text-emerald-600 mt-1 block">{{ $stats['diterima'] }}</span>
            </div>
        </div>

        <!-- Tabel Daftar Pelamar -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Kandidat Mahasiswa Pelamar</h2>
                <span class="text-xs text-slate-500">{{ $applications->count() }} Berkas</span>
            </div>

            @if ($applications->isEmpty())
                <div class="p-12 text-center">
                    <p class="text-xs text-slate-500">Belum ada pelamar yang mengajukan berkas ke lowongan perusahaan Anda.</p>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($applications as $app)
                        @php
                            $mhs = $app->user;
                            $profile = $mhs->studentProfile;
                        @endphp
                        <div class="p-6 hover:bg-slate-50/60 transition space-y-4">
                            <!-- Baris 1: Status & Header Info -->
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-2xs font-extrabold border {{ $app->status_badge_class }} whitespace-nowrap">
                                        {{ $app->status_label }}
                                    </span>
                                    <span class="text-2xs font-mono text-slate-400">ID: {{ $app->application_number ?? 'APP-' . $app->id }}</span>
                                    @if ($app->verification_token)
                                        <a href="{{ route('surat.tugas', $app->verification_token) }}" target="_blank"
                                            class="text-3xs text-indigo-600 hover:underline font-semibold bg-indigo-50 px-2 py-0.5 rounded whitespace-nowrap border border-indigo-200">
                                            📄 Surat Tugas (SHA-256)
                                        </a>
                                    @endif
                                </div>
                                <div class="text-3xs text-slate-400 font-mono">
                                    <span>Masuk: {{ $app->created_at->format('d M Y') }}</span>
                                </div>
                            </div>

                            <!-- Baris 2: Nama Mahasiswa & Posisi -->
                            <div>
                                <h3 class="text-base font-extrabold text-slate-900">{{ $mhs->name }}</h3>
                                <p class="text-xs text-slate-600 mt-0.5">
                                    NIM: <strong class="font-mono text-slate-800">{{ $profile?->nim ?? '-' }}</strong> · 
                                    <span>{{ $profile?->program?->name ?? 'Teknik Informatika (S1)' }}</span> · 
                                    <span class="font-bold text-[#0066CC]">{{ $profile?->program?->institution?->name ?? 'Institut Teknologi Bandung' }}</span>
                                </p>
                            </div>

                            <!-- Baris 3: Kualifikasi & Posisi -->
                            <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-2xs text-slate-500">
                                <span class="bg-slate-100 px-2.5 py-1 rounded-lg font-medium whitespace-nowrap">Semester {{ $profile?->semester ?? 5 }}</span>
                                <span class="bg-slate-100 px-2.5 py-1 rounded-lg font-medium whitespace-nowrap">{{ $profile?->sks_completed ?? 90 }} SKS Lulus</span>
                                <span class="bg-emerald-50 text-emerald-800 px-2.5 py-1 rounded-lg font-bold whitespace-nowrap border border-emerald-200">IPK {{ number_format($profile?->gpa ?? 3.4, 2) }}</span>
                                <span class="whitespace-nowrap">Melamar Posisi: <strong class="text-slate-800">{{ $app->opportunity->title }}</strong></span>
                            </div>

                            @if ($app->partner_notes)
                                <p class="text-2xs text-slate-600 bg-slate-50 p-3 rounded-2xl border border-slate-200 leading-relaxed">
                                    <strong class="text-slate-700">Catatan Seleksi:</strong> {{ $app->partner_notes }}
                                </p>
                            @endif

                            <!-- Baris 4: Action Row -->
                            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                                <span class="text-3xs text-slate-400 font-medium">Status Terakhir: {{ $app->status_label }}</span>

                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($app->status !== \App\Models\ApplicationLog::STATUS_DITERIMA && $app->status !== \App\Models\ApplicationLog::STATUS_APPROVED_DOSEN)
                                        <form action="{{ route('perusahaan.pelamar.update-status', $app->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="wawancara">
                                            <input type="hidden" name="partner_notes" value="Kandidat lolos seleksi berkas awal dan diundang wawancara teknis.">
                                            <button type="submit" 
                                                class="px-4 py-2 rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-700 font-bold text-xs border border-purple-200 transition whitespace-nowrap">
                                                Undang Wawancara
                                            </button>
                                        </form>

                                        <form action="{{ route('perusahaan.pelamar.update-status', $app->id) }}" method="POST"
                                            onsubmit="return confirm('Konfirmasi penerimaan magang mahasiswa ini? Sistem akan memicu audit jadwal AI dan meneruskan ke Dosen Pembimbing ITB.');">
                                            @csrf
                                            <input type="hidden" name="action" value="diterima">
                                            <input type="hidden" name="partner_notes" value="Selamat! Anda resmi diterima magang di perusahaan kami.">
                                            <button type="submit" 
                                                class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-xs transition whitespace-nowrap">
                                                ✓ Terima Mahasiswa
                                            </button>
                                        </form>

                                        <form action="{{ route('perusahaan.pelamar.update-status', $app->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menolak pelamar ini?');">
                                            @csrf
                                            <input type="hidden" name="action" value="ditolak">
                                            <input type="hidden" name="partner_notes" value="Mohon maaf, kualifikasi belum memenuhi kuota lowongan ini.">
                                            <button type="submit" 
                                                class="px-3 py-2 rounded-xl text-rose-600 hover:bg-rose-50 font-semibold text-xs transition whitespace-nowrap">
                                                Tolak
                                            </button>
                                        </form>
                                    @else
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold whitespace-nowrap">
                                                ✓ Diterima Resmi ({{ $app->status === \App\Models\ApplicationLog::STATUS_APPROVED_DOSEN ? 'Disahkan Dosen ITB' : ($app->status === \App\Models\ApplicationLog::STATUS_SELESAI ? 'Selesai 20 SKS' : 'Menunggu Dosen') }})
                                            </span>
                                            @if (in_array($app->status, [\App\Models\ApplicationLog::STATUS_APPROVED_DOSEN, \App\Models\ApplicationLog::STATUS_SELESAI]))
                                                <a href="{{ route('perusahaan.pelamar.logbook', $app->id) }}" 
                                                    class="px-3.5 py-1.5 rounded-xl bg-blue-50 border border-blue-200 hover:bg-blue-100 text-[#0066CC] font-bold text-xs transition flex items-center gap-1 shadow-2xs whitespace-nowrap">
                                                    <span>📅 Logbook (960 Jam)</span>
                                                </a>
                                                <a href="{{ route('perusahaan.pelamar.evaluasi', $app->id) }}" 
                                                    class="px-3.5 py-1.5 rounded-xl bg-[#0066CC] hover:bg-blue-700 text-white font-bold text-xs transition flex items-center gap-1 shadow-2xs whitespace-nowrap">
                                                    <span>⭐ Evaluasi Akhir (360°)</span>
                                                </a>
                                                @if ($app->verification_token && ($app->status === \App\Models\ApplicationLog::STATUS_SELESAI || $app->finalEvaluation?->status === \App\Models\InternshipFinalEvaluation::STATUS_FINALIZED))
                                                    <a href="{{ route('transkrip.resmi', $app->verification_token) }}" 
                                                        class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs transition flex items-center gap-1 shadow-2xs whitespace-nowrap">
                                                        <span>🎓 Transkrip 20 SKS</span>
                                                    </a>
                                                @endif
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
