<x-app-layout title="Pelacakan Lamaran & Peluang Tersimpan — MAGANGNUSA">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 sm:space-y-8">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <nav class="flex text-xs text-slate-500 mb-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-2">
                        <li><a href="{{ route('home') }}" class="hover:text-[#0066CC]">Beranda</a></li>
                        <li><span class="text-slate-300">/</span></li>
                        <li><a href="{{ route('mahasiswa.dashboard') }}" class="hover:text-[#0066CC]">Dashboard</a></li>
                        <li><span class="text-slate-300">/</span></li>
                        <li class="text-slate-800 font-bold">Pelacakan &amp; Simpanan</li>
                    </ol>
                </nav>
                <h1 class="text-2xl sm:text-3xl font-black text-[#0A2540] tracking-tight">Pelacakan Lamaran &amp; Peluang Tersimpan</h1>
                <p class="text-xs text-slate-500 mt-1">Kelola daftar minat magang dan pantau status tindak lanjut pendaftaran Anda secara mandiri.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('peluang.index') }}" 
                    class="px-5 py-2.5 rounded-2xl bg-[#0066CC] hover:bg-blue-700 text-white text-xs font-bold shadow-xs hover:shadow transition flex items-center gap-2 shrink-0">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <span>Cari Peluang Baru</span>
                </a>
            </div>
        </div>

        <!-- Kartu Metrik Ringkasan Bento -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-2xs hover:-translate-y-0.5 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <span class="text-slate-400 text-3xs font-extrabold uppercase tracking-wider block">Peluang Tersimpan</span>
                    <span class="text-base">⭐</span>
                </div>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-3xl font-black text-[#0A2540]">{{ $stats['total_saved'] }}</span>
                    <span class="text-xs text-slate-500 font-semibold">bookmark</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-2xs hover:-translate-y-0.5 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <span class="text-[#0066CC] text-3xs font-extrabold uppercase tracking-wider block">Sudah Submit Mitra</span>
                    <span class="text-base">📤</span>
                </div>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-3xl font-black text-[#0066CC]">{{ $stats['total_logged'] }}</span>
                    <span class="text-xs text-slate-500 font-semibold">dicatat</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-2xs hover:-translate-y-0.5 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <span class="text-amber-600 text-3xs font-extrabold uppercase tracking-wider block">Dalam Proses Seleksi</span>
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                </div>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-3xl font-black text-amber-600">{{ $stats['total_process'] }}</span>
                    <span class="text-xs text-slate-500 font-semibold">tahap seleksi</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl border border-slate-200/90 shadow-2xs hover:-translate-y-0.5 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <span class="text-emerald-600 text-3xs font-extrabold uppercase tracking-wider block">Selesai / Terkonfirmasi</span>
                    <span class="text-base">✅</span>
                </div>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-3xl font-black text-emerald-600">{{ $stats['total_completed'] }}</span>
                    <span class="text-xs text-slate-500 font-semibold">hasil akhir</span>
                </div>
            </div>
        </div>

        <!-- Banner Panduan Status Lamaran -->
        <div class="p-4 sm:p-5 bg-blue-50/70 rounded-3xl border border-blue-200 text-xs text-slate-800 flex items-start gap-3.5 shadow-2xs">
            <div class="w-8 h-8 rounded-xl bg-[#0066CC] text-white flex items-center justify-center shrink-0 font-bold text-sm shadow-xs">
                ℹ️
            </div>
            <div>
                <strong class="font-extrabold block mb-0.5 text-[#0A2540]">Tentang Status Tindak Lanjut Lamaran:</strong>
                <p class="leading-relaxed text-slate-600">
                    Status yang tertera di halaman ini mencatat perkembangan pendaftaran Anda di mitra industri. Jika lowongan telah disetujui Dosen Pembimbing, Surat Tugas Resmi berkriptografi SHA-256 dan akses Smart Schedule 24 Minggu (960 Jam) akan otomatis aktif.
                </p>
            </div>
        </div>

        <!-- Bagian 1: Log Pelacakan Lamaran Mahasiswa -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="p-6 sm:p-7 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base sm:text-lg font-black text-[#0A2540] tracking-tight">Log Pelacakan Pendaftaran Magang</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar peluang yang telah Anda catat status prosesnya di kanal mitra.</p>
                </div>
                <span class="text-3xs font-extrabold px-3 py-1 bg-slate-100 text-slate-700 rounded-full border border-slate-200">
                    {{ $applicationLogs->count() }} Tercatat
                </span>
            </div>

            @if ($applicationLogs->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Belum Ada Lamaran yang Dicatat</h3>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto mb-4 leading-relaxed">
                        Setelah membuka lowongan dan mendaftar melalui situs resmi mitra industri, catat status dan nomor registrasi Anda di halaman detail lowongan.
                    </p>
                    <a href="{{ route('peluang.index') }}" class="inline-flex items-center text-xs text-[#0066CC] font-bold hover:underline">
                        Jelajahi Katalog Peluang &rarr;
                    </a>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($applicationLogs as $log)
                        <div class="p-6 sm:p-7 hover:bg-slate-50/50 transition space-y-4">
                            <!-- Baris 1: Status Badge, Nama Perusahaan, ID Registrasi, & Tanggal -->
                            <div class="flex flex-wrap items-center justify-between gap-2.5">
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-2xs font-extrabold border {{ $log->status_badge_class }} whitespace-nowrap shadow-2xs">
                                        {{ $log->status_label }}
                                    </span>
                                    <span class="text-xs text-slate-300 font-semibold">•</span>
                                    <span class="text-xs font-bold text-slate-700">{{ $log->opportunity->company->name }}</span>
                                    @if ($log->application_number)
                                        <span class="text-3xs bg-slate-100 text-slate-700 px-2.5 py-0.5 rounded-md font-mono font-bold border border-slate-200">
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

                            <!-- Baris 2: Judul Posisi (Ruang Penuh Tanpa Terhimpit) -->
                            <div>
                                <h3 class="text-base sm:text-lg font-black text-[#0A2540] tracking-tight">
                                    <a href="{{ route('peluang.show', $log->opportunity->id) }}" class="hover:text-[#0066CC] transition">
                                        {{ $log->opportunity->title }}
                                    </a>
                                </h3>
                            </div>

                            <!-- Baris 3: Catatan Mahasiswa & Catatan Mitra (Jika Ada) -->
                            @if ($log->notes || $log->partner_notes)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                                    @if ($log->notes)
                                        <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200/80 text-slate-600">
                                            <span class="font-bold text-slate-800 block text-3xs uppercase tracking-wider mb-0.5">Catatan Mahasiswa:</span>
                                            <p class="leading-relaxed text-xs">{{ $log->notes }}</p>
                                        </div>
                                    @endif
                                    @if ($log->partner_notes)
                                        <div class="p-3 bg-blue-50/70 rounded-2xl border border-blue-200 text-slate-800">
                                            <span class="font-bold text-[#0066CC] block text-3xs uppercase tracking-wider mb-0.5">Catatan / Wawancara Mitra:</span>
                                            <p class="leading-relaxed text-xs">{{ $log->partner_notes }}</p>
                                            @if ($log->interview_scheduled_at)
                                                <span class="mt-1 block font-bold text-3xs text-[#0066CC] font-mono">Jadwal: {{ $log->interview_scheduled_at->format('d M Y H:i') }} WIB</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Baris 4: Tombol Aksi Mandiri (Baris Penuh, Bersih & Tidak Menghimpit Judul) -->
                            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                                <span class="text-3xs text-slate-400 font-medium">Diperbarui: {{ $log->updated_at->locale('id')->diffForHumans() }}</span>

                                <div class="flex items-center gap-2 flex-wrap">
                                    @if ($log->status === \App\Models\ApplicationLog::STATUS_SELESAI && $log->verification_token)
                                        <a href="{{ route('transkrip.resmi', $log->verification_token) }}" 
                                            class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs transition flex items-center gap-1.5 shadow-xs whitespace-nowrap">
                                            <span>🎓 Transkrip MBKM 20 SKS (SHA-256)</span>
                                        </a>
                                        <a href="{{ route('mahasiswa.lamaran.logbook', $log->id) }}" 
                                            class="px-3.5 py-2 rounded-xl bg-[#0066CC] hover:bg-blue-700 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-xs whitespace-nowrap">
                                            <span>📅 Logbook (960 Jam)</span>
                                        </a>
                                        <a href="{{ route('surat.tugas', $log->verification_token) }}" 
                                            class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition flex items-center gap-1.5 whitespace-nowrap border border-slate-200">
                                            <span>📄 Surat Tugas</span>
                                        </a>
                                    @elseif ($log->status === \App\Models\ApplicationLog::STATUS_APPROVED_DOSEN && $log->verification_token)
                                        <a href="{{ route('mahasiswa.lamaran.logbook', $log->id) }}" 
                                            class="px-4 py-2 rounded-xl bg-[#0066CC] hover:bg-blue-700 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-xs whitespace-nowrap">
                                            <span>📅 Schedule &amp; Logbook (960 Jam)</span>
                                        </a>
                                        <a href="{{ route('surat.tugas', $log->verification_token) }}" 
                                            class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-xs whitespace-nowrap">
                                            <span>📄 Surat Tugas Resmi</span>
                                        </a>
                                    @elseif ($log->status === \App\Models\ApplicationLog::STATUS_DITERIMA && $log->verification_token)
                                        <a href="{{ route('dosen.review', $log->verification_token) }}" 
                                            class="px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-xs whitespace-nowrap">
                                            <span>Pengesahan Dosen Pembimbing &rarr;</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('peluang.show', $log->opportunity->id) }}" 
                                        class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition whitespace-nowrap border border-slate-200">
                                        Detail Lowongan
                                    </a>
                                    <a href="{{ $log->opportunity->official_application_url }}" target="_blank" rel="noopener noreferrer"
                                        class="px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-[#0066CC] font-bold text-xs transition flex items-center gap-1.5 whitespace-nowrap border border-blue-200/60">
                                        <span>Portal Mitra</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

        <!-- Bagian 2: Peluang Tersimpan / Bookmark -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="p-6 sm:p-7 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base sm:text-lg font-black text-[#0A2540] tracking-tight">Peluang Tersimpan (Favorit)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar lowongan yang Anda bookmark untuk ditinjau lebih lanjut.</p>
                </div>
                <span class="text-3xs font-extrabold px-3 py-1 bg-slate-100 text-slate-700 rounded-full border border-slate-200">
                    {{ $savedOpportunities->count() }} Tersimpan
                </span>
            </div>

            @if ($savedOpportunities->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Belum Ada Peluang Tersimpan</h3>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto mb-4 leading-relaxed">
                        Simpan peluang magang menarik dengan menekan tombol "Simpan Lowongan Ini" pada detail peluang.
                    </p>
                    <a href="{{ route('peluang.index') }}" class="inline-flex items-center text-xs text-[#0066CC] font-bold hover:underline">
                        Buka Katalog Peluang &rarr;
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-6 sm:p-7">
                    @foreach ($savedOpportunities as $saved)
                        <div class="p-6 rounded-3xl border border-slate-200/90 hover:border-blue-300 hover:shadow-md transition bg-white flex flex-col justify-between group space-y-4 shadow-2xs">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-bold text-slate-700">{{ $saved->opportunity->company->name }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-3xs font-extrabold {{ $saved->opportunity->is_deadline_passed ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                        {{ $saved->opportunity->is_deadline_passed ? 'Telah Ditutup' : 'Tenggat: ' . $saved->opportunity->application_deadline->format('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="text-base font-black text-[#0A2540] mb-2 group-hover:text-[#0066CC] transition">
                                    <a href="{{ route('peluang.show', $saved->opportunity->id) }}">
                                        {{ $saved->opportunity->title }}
                                    </a>
                                </h3>
                                <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ $saved->opportunity->description }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                                <a href="{{ route('peluang.show', $saved->opportunity->id) }}" 
                                    class="text-xs font-bold text-[#0066CC] hover:text-blue-800 transition inline-flex items-center gap-1">
                                    <span>Lihat Detail &amp; Syarat</span>
                                    <span>&rarr;</span>
                                </a>

                                <form action="{{ route('mahasiswa.peluang.toggle-save', $saved->opportunity->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-2xs text-rose-600 hover:text-rose-800 hover:underline font-bold transition">
                                        Hapus Simpanan
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
