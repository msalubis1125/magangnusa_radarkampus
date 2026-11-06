<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <nav class="flex text-xs text-slate-500 mb-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1">
                        <li><a href="{{ route('home') }}" class="hover:text-indigo-600">Beranda</a></li>
                        <li><span class="mx-1 text-slate-400">/</span></li>
                        <li><a href="{{ route('mahasiswa.dashboard') }}" class="hover:text-indigo-600">Dashboard</a></li>
                        <li><span class="mx-1 text-slate-400">/</span></li>
                        <li class="text-slate-800 font-semibold">Pelacakan & Simpanan</li>
                    </ol>
                </nav>
                <h1 class="text-2xl font-bold text-slate-900">Pelacakan Lamaran & Peluang Tersimpan</h1>
                <p class="text-xs text-slate-500 mt-1">Kelola daftar minat magang dan pantau status tindak lanjut pendaftaran Anda secara mandiri.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('peluang.index') }}" 
                    class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-xs transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <span>Cari Peluang Baru</span>
                </a>
            </div>
        </div>

        <!-- Kartu Metrik Ringkasan -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-slate-400 text-xs font-semibold uppercase tracking-wider block">Peluang Tersimpan</span>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-slate-900">{{ $stats['total_saved'] }}</span>
                    <span class="text-xs text-slate-500">bookmark</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-slate-400 text-xs font-semibold uppercase tracking-wider block">Sudah Submit Mitra</span>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-blue-600">{{ $stats['total_logged'] }}</span>
                    <span class="text-xs text-slate-500">dicatat</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-slate-400 text-xs font-semibold uppercase tracking-wider block">Dalam Proses Seleksi</span>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-amber-600">{{ $stats['total_process'] }}</span>
                    <span class="text-xs text-slate-500">tahap seleksi</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-slate-400 text-xs font-semibold uppercase tracking-wider block">Selesai / Terkonfirmasi</span>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-emerald-600">{{ $stats['total_completed'] }}</span>
                    <span class="text-xs text-slate-500">hasil akhir</span>
                </div>
            </div>
        </div>

        <!-- Banner Panduan Status Lamaran (Status 5) -->
        <div class="p-4 bg-indigo-50/70 rounded-2xl border border-indigo-200 text-xs text-indigo-900 flex items-start gap-3">
            <svg class="w-5 h-5 text-indigo-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <strong class="font-bold block mb-0.5">Tentang Status Tindak Lanjut Lamaran:</strong>
                Status yang tertera di halaman ini merupakan catatan mandiri Anda untuk membantu mengorganisasi proses pendaftaran magang. MAGANGNUSA menghubungkan Anda ke kanal resmi industri dan tidak memproses seleksi berkas secara sepihak.
            </div>
        </div>

        <!-- Bagian 1: Log Pelacakan Lamaran Mahasiswa -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Log Pelacakan Pendaftaran Magang</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar peluang yang telah Anda catat status prosesnya di kanal mitra.</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg">
                    {{ $applicationLogs->count() }} Tercatat
                </span>
            </div>

            @if ($applicationLogs->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Belum Ada Lamaran yang Dicatat</h3>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto mb-4">
                        Setelah membuka lowongan dan mendaftar melalui situs resmi mitra industri, catat status dan nomor registrasi Anda di halaman detail lowongan.
                    </p>
                    <a href="{{ route('peluang.index') }}" class="inline-flex items-center text-xs text-indigo-600 font-semibold hover:underline">
                        Jelajahi Katalog Peluang &rarr;
                    </a>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($applicationLogs as $log)
                        <div class="p-6 hover:bg-slate-50/60 transition flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="space-y-2">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-2xs font-bold border {{ $log->status_badge_class }}">
                                        {{ $log->status_label }}
                                    </span>
                                    <span class="text-xs text-slate-400 font-semibold">·</span>
                                    <span class="text-xs text-slate-600 font-medium">{{ $log->opportunity->company->name }}</span>
                                    @if ($log->application_number)
                                        <span class="text-2xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-mono">
                                            ID: {{ $log->application_number }}
                                        </span>
                                    @endif
                                </div>
                                <h3 class="text-base font-bold text-slate-900">
                                    <a href="{{ route('peluang.show', $log->opportunity->id) }}" class="hover:text-indigo-600 hover:underline">
                                        {{ $log->opportunity->title }}
                                    </a>
                                </h3>
                                @if ($log->notes)
                                    <p class="text-xs text-slate-600 bg-slate-50 p-2.5 rounded-lg border border-slate-150 inline-block max-w-2xl">
                                        <span class="font-semibold text-slate-700">Catatan Mahasiswa:</span> {{ $log->notes }}
                                    </p>
                                @endif
                                @if ($log->partner_notes)
                                    <p class="text-xs text-indigo-900 bg-indigo-50/70 p-2.5 rounded-lg border border-indigo-200 inline-block max-w-2xl">
                                        <span class="font-bold text-indigo-950">Catatan/Wawancara Mitra:</span> {{ $log->partner_notes }}
                                        @if ($log->interview_scheduled_at)
                                            · <span class="font-semibold">Jadwal: {{ $log->interview_scheduled_at->format('d M Y H:i') }} WIB</span>
                                        @endif
                                    </p>
                                @endif
                                <div class="flex items-center gap-4 text-2xs text-slate-400">
                                    @if ($log->applied_at)
                                        <span>Tanggal Submit: <strong class="text-slate-600">{{ $log->applied_at->format('d M Y') }}</strong></span>
                                    @endif
                                    <span>Diperbarui: {{ $log->updated_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0 flex-wrap">
                                @if ($log->status === \App\Models\ApplicationLog::STATUS_APPROVED_DOSEN && $log->verification_token)
                                    <a href="{{ route('surat.tugas', $log->verification_token) }}" 
                                        class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-xs">
                                        <span>📄 Surat Tugas Resmi (E-Signature)</span>
                                    </a>
                                @elseif ($log->status === \App\Models\ApplicationLog::STATUS_DITERIMA && $log->verification_token)
                                    <a href="{{ route('dosen.review', $log->verification_token) }}" 
                                        class="px-3.5 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs transition flex items-center gap-1.5 shadow-xs">
                                        <span>Pengesahan Dosen Pembimbing &rarr;</span>
                                    </a>
                                @endif
                                <a href="{{ route('peluang.show', $log->opportunity->id) }}" 
                                    class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                                    Detail / Ubah Status
                                </a>
                                <a href="{{ $log->opportunity->official_application_url }}" target="_blank" rel="noopener noreferrer"
                                    class="px-3.5 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold text-xs transition flex items-center gap-1.5">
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

        <!-- Bagian 2: Peluang Tersimpan / Bookmark -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Peluang Tersimpan (Favorit)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar lowongan yang Anda bookmark untuk ditinjau lebih lanjut.</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg">
                    {{ $savedOpportunities->count() }} Tersimpan
                </span>
            </div>

            @if ($savedOpportunities->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Belum Ada Peluang Tersimpan</h3>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto mb-4">
                        Simpan peluang magang menarik dengan menekan tombol "Simpan Lowongan Ini" pada detail peluang.
                    </p>
                    <a href="{{ route('peluang.index') }}" class="inline-flex items-center text-xs text-indigo-600 font-semibold hover:underline">
                        Buka Katalog Peluang &rarr;
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-6">
                    @foreach ($savedOpportunities as $saved)
                        <div class="p-5 rounded-2xl border border-slate-200 hover:border-indigo-300 hover:shadow-xs transition bg-white flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-semibold text-slate-600">{{ $saved->opportunity->company->name }}</span>
                                    <span class="px-2 py-0.5 rounded text-2xs font-semibold {{ $saved->opportunity->is_deadline_passed ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        {{ $saved->opportunity->is_deadline_passed ? 'Telah Ditutup' : 'Tenggat: ' . $saved->opportunity->application_deadline->format('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="text-base font-bold text-slate-900 mb-2">
                                    <a href="{{ route('peluang.show', $saved->opportunity->id) }}" class="hover:text-indigo-600">
                                        {{ $saved->opportunity->title }}
                                    </a>
                                </h3>
                                <p class="text-xs text-slate-500 line-clamp-2 mb-4 leading-relaxed">
                                    {{ $saved->opportunity->description }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                                <a href="{{ route('peluang.show', $saved->opportunity->id) }}" 
                                    class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                                    Lihat Detail & Syarat &rarr;
                                </a>

                                <form action="{{ route('mahasiswa.peluang.toggle-save', $saved->opportunity->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-2xs text-rose-600 hover:text-rose-800 hover:underline font-medium">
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
