<x-app-layout title="Dashboard Mahasiswa — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Header Profil Mahasiswa -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800">
                            Peran: {{ $user->role_label }}
                        </span>
                        <span class="text-xs bg-amber-100 text-amber-800 font-medium px-2 py-0.5 rounded">
                            DATA SIMULASI
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ $user->name }}</h1>
                    <p class="text-sm text-slate-500 font-mono mt-0.5">{{ $user->email }} · {{ $user->phone }}</p>
                </div>
                <div class="flex flex-col sm:items-end gap-2">
                    <div class="text-left sm:text-right">
                        <p class="text-xs text-slate-400">Kampus & Program Studi</p>
                        <p class="font-bold text-slate-800 text-sm">{{ $profile?->program?->institution?->name ?? 'UIN Suska Riau [SIMULASI]' }}</p>
                        <p class="text-xs text-indigo-600 font-medium">{{ $profile?->program?->name ?? 'Sistem Informasi' }}</p>
                    </div>
                    <div class="flex items-center gap-2 mt-1">
                        <a href="{{ route('mahasiswa.profil.edit') }}" 
                            class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition">
                            Ubah Profil
                        </a>
                        <a href="{{ route('mahasiswa.lamaran.index') }}" 
                            class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs transition">
                            Pelacakan & Simpanan
                        </a>
                        <a href="{{ route('mahasiswa.evaluasi.index') }}" 
                            class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold text-xs transition">
                            Riwayat Evaluasi
                        </a>
                    </div>
                </div>
            </div>

            <!-- Kartu Atribut Minimum Akademik (untuk Eligibility Lens) -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-8 pt-6 border-t border-slate-100">
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">NIM</p>
                    <p class="text-lg font-bold text-slate-900 font-mono mt-0.5">{{ $profile?->nim ?? '-' }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Semester Aktif</p>
                    <p class="text-lg font-bold text-indigo-600 mt-0.5">Semester {{ $profile?->semester ?? '-' }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">SKS Kumulatif Lulus</p>
                    <p class="text-lg font-bold text-indigo-600 mt-0.5">{{ $profile?->sks_completed ?? '-' }} SKS</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Indeks Prestasi (IPK)</p>
                    <p class="text-lg font-bold text-emerald-600 mt-0.5">{{ number_format($profile?->gpa ?? 0, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Metrik Singkat Pelacakan & Evaluasi -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Peluang Tersimpan</span>
                    <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $savedCount }}</span>
                </div>
                <a href="{{ route('mahasiswa.lamaran.index') }}" class="text-xs text-indigo-600 font-semibold hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Lamaran Sedang Dilacak</span>
                    <span class="text-2xl font-black text-indigo-600 mt-1 block">{{ $applicationLogsCount }}</span>
                </div>
                <a href="{{ route('mahasiswa.lamaran.index') }}" class="text-xs text-indigo-600 font-semibold hover:underline">
                    Kelola Log &rarr;
                </a>
            </div>

            <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Evaluasi Eligibility Lens</span>
                    <span class="text-2xl font-black text-emerald-600 mt-1 block">{{ $latestEvaluations->count() }}</span>
                </div>
                <a href="{{ route('mahasiswa.evaluasi.index') }}" class="text-xs text-indigo-600 font-semibold hover:underline">
                    Riwayat &rarr;
                </a>
            </div>
        </div>

        <!-- 2 Kolom: Peluang Tersimpan & Log Pelacakan Lamaran -->
        <div class="grid md:grid-cols-2 gap-6">
            
            <!-- Kolom 1: Peluang Tersimpan -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Peluang Tersimpan</h2>
                            <p class="text-xs text-slate-500">Lowongan yang Anda simpan untuk ditinjau.</p>
                        </div>
                        <a href="{{ route('mahasiswa.lamaran.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                            Lihat Semua
                        </a>
                    </div>

                    @if ($savedOpportunities->isEmpty())
                        <div class="p-8 text-center bg-slate-50 rounded-xl border border-slate-150">
                            <p class="text-xs text-slate-500 mb-2">Belum ada peluang yang disimpan.</p>
                            <a href="{{ route('peluang.index') }}" class="text-xs text-indigo-600 font-semibold hover:underline">
                                Jelajahi Lowongan &rarr;
                            </a>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach ($savedOpportunities as $saved)
                                <div class="p-3.5 rounded-xl border border-slate-100 hover:border-indigo-200 bg-slate-50/60 transition flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-2xs text-slate-500 font-medium truncate">{{ $saved->opportunity->company->name }}</p>
                                        <h4 class="text-xs font-bold text-slate-900 truncate">
                                            <a href="{{ route('peluang.show', $saved->opportunity->id) }}" class="hover:text-indigo-600">
                                                {{ $saved->opportunity->title }}
                                            </a>
                                        </h4>
                                        <span class="text-3xs text-slate-400">Tenggat: {{ $saved->opportunity->application_deadline->format('d M Y') }}</span>
                                    </div>
                                    <a href="{{ route('peluang.show', $saved->opportunity->id) }}" 
                                        class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-2xs font-semibold text-slate-700 hover:bg-slate-50 shrink-0">
                                        Detail
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100">
                    <a href="{{ route('peluang.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline flex items-center gap-1">
                        <span>Cari Lowongan Lain di Katalog Publik</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Kolom 2: Log Pelacakan Lamaran Mandiri -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Pelacakan Proses Lamaran</h2>
                            <p class="text-xs text-slate-500">Status tindak lanjut yang Anda catat secara mandiri.</p>
                        </div>
                        <a href="{{ route('mahasiswa.lamaran.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                            Kelola
                        </a>
                    </div>

                    @if ($applicationLogs->isEmpty())
                        <div class="p-8 text-center bg-slate-50 rounded-xl border border-slate-150">
                            <p class="text-xs text-slate-500 mb-2">Belum ada status lamaran yang dicatat.</p>
                            <span class="text-2xs text-slate-400 block">Setelah melamar melalui situs mitra, catat nomor registrasi & statusnya di detail lowongan.</span>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach ($applicationLogs as $log)
                                <div class="p-3.5 rounded-xl border border-slate-100 bg-slate-50/60 transition flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="px-2 py-0.5 rounded text-3xs font-bold border {{ $log->status_badge_class }}">
                                                {{ $log->status_label }}
                                            </span>
                                            <span class="text-2xs text-slate-500 truncate">{{ $log->opportunity->company->name }}</span>
                                        </div>
                                        <h4 class="text-xs font-bold text-slate-900 truncate">
                                            <a href="{{ route('peluang.show', $log->opportunity->id) }}" class="hover:text-indigo-600">
                                                {{ $log->opportunity->title }}
                                            </a>
                                        </h4>
                                        @if ($log->notes)
                                            <p class="text-3xs text-slate-500 truncate mt-0.5">{{ $log->notes }}</p>
                                        @endif
                                    </div>
                                    <a href="{{ route('peluang.show', $log->opportunity->id) }}" 
                                        class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-2xs font-semibold text-slate-700 hover:bg-slate-50 shrink-0">
                                        Update
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 text-3xs text-slate-400 leading-normal">
                    <strong>Catatan Transparansi:</strong> Status lamaran dicatat sendiri oleh mahasiswa dan tidak terhubung otomatis dengan sistem seleksi internal mitra.
                </div>
            </div>

        </div>

    </div>
</x-app-layout>
