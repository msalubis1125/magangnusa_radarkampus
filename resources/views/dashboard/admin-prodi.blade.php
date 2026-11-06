<x-app-layout title="Dashboard Admin Prodi — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- BENTO HERO SECTION: CAKUPAN OTORITAS PRODI -->
        <div class="relative overflow-hidden rounded-3xl bg-linear-to-br from-brand-navy-950 via-brand-navy-900 to-slate-950 border border-brand-navy-800 text-white p-6 sm:p-8 shadow-xl shadow-brand-navy-950/20">
            <!-- Background Glow & Grid Accents -->
            <div class="absolute -top-24 -right-24 w-80 h-80 bg-brand-teal-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-brand-corporate-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-3xs font-extrabold uppercase tracking-wider bg-brand-navy-800/90 text-brand-teal-300 border border-brand-navy-700">
                            <span class="w-2 h-2 rounded-full bg-brand-teal-400 animate-pulse"></span>
                            Peran: {{ $user->role_label }}
                        </span>
                        <span class="text-3xs bg-brand-gold-500/20 text-brand-gold-300 border border-brand-gold-500/40 font-bold px-2.5 py-0.5 rounded-full">
                            DATA SIMULASI
                        </span>
                        <span class="text-3xs bg-white/10 text-slate-300 border border-white/15 font-mono px-2.5 py-0.5 rounded-full">
                            Portal Tata Kelola MBKM
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-brand-navy-800 border border-brand-navy-700 flex items-center justify-center text-brand-gold-400 font-extrabold text-lg shadow-inner">
                            🏛️
                        </div>
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">{{ $user->name }}</h1>
                            <p class="text-xs text-slate-300 font-mono mt-0.5">{{ $user->email }} · {{ $user->phone }}</p>
                        </div>
                    </div>
                </div>

                <!-- Server-Side Scoping Card -->
                <div class="p-5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md text-left lg:text-right space-y-1.5 max-w-sm">
                    <div class="flex items-center lg:justify-end gap-1.5 text-brand-teal-300 text-3xs font-extrabold uppercase tracking-wider">
                        <span>🔒</span>
                        <span>Cakupan Wewenang (Scoping Server-Side)</span>
                    </div>
                    <p class="font-black text-white text-base leading-tight">{{ $program?->name ?? 'Sistem Informasi (S1)' }}</p>
                    <p class="text-xs text-slate-300">{{ $institution?->name ?? 'UIN Sultan Syarif Kasim Riau' }}</p>
                    <div class="pt-2 flex items-center lg:justify-end gap-2">
                        <span class="text-4xs font-mono uppercase bg-emerald-500/20 text-emerald-300 px-2 py-0.5 rounded border border-emerald-500/30 font-bold">
                            Akreditasi Unggul
                        </span>
                        <span class="text-4xs font-mono uppercase bg-brand-teal-500/20 text-brand-teal-300 px-2 py-0.5 rounded border border-brand-teal-500/30 font-bold">
                            SSOT SIAKAD Aktif
                        </span>
                    </div>
                </div>
            </div>

            <!-- BENTO STAT TILES -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-8 pt-6 border-t border-white/10">
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs hover:bg-white/10 transition">
                    <div class="flex items-center justify-between">
                        <p class="text-3xs font-bold text-slate-300 uppercase tracking-wider">Mahasiswa Terdata di Prodi</p>
                        <span class="text-base">🎓</span>
                    </div>
                    <p class="text-2xl font-black text-white mt-1">{{ $studentCount }} <span class="text-xs font-semibold text-slate-300">Mahasiswa</span></p>
                    <p class="text-4xs text-brand-teal-300 mt-1">Sinkronisasi SIAKAD terverifikasi</p>
                </div>

                <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-400/30 backdrop-blur-xs hover:bg-amber-500/20 transition">
                    <div class="flex items-center justify-between">
                        <p class="text-3xs font-bold text-amber-300 uppercase tracking-wider">Menunggu Verifikasi</p>
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-ping"></span>
                    </div>
                    <p class="text-3xl font-black text-amber-300 mt-1">{{ $pendingVerificationCount }}</p>
                    <p class="text-4xs text-amber-200 mt-1">Lowongan mitra butuh pengesahan</p>
                </div>

                <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-400/30 backdrop-blur-xs hover:bg-emerald-500/20 transition">
                    <div class="flex items-center justify-between">
                        <p class="text-3xs font-bold text-emerald-300 uppercase tracking-wider">Telah Disahkan Prodi</p>
                        <span class="text-base">✅</span>
                    </div>
                    <p class="text-3xl font-black text-emerald-300 mt-1">{{ $approvedCount }}</p>
                    <p class="text-4xs text-emerald-200 mt-1">Sesuai kurikulum MBKM 20 SKS</p>
                </div>

                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs hover:bg-white/10 transition">
                    <div class="flex items-center justify-between">
                        <p class="text-3xs font-bold text-slate-300 uppercase tracking-wider">Status Kerja Sama Kampus</p>
                        <span class="text-base">🤝</span>
                    </div>
                    <p class="text-base font-black text-emerald-400 mt-1 capitalize">{{ $institution?->partnership_status ?? 'Terverifikasi' }}</p>
                    <p class="text-4xs text-slate-300 mt-1">Payung hukum MoA / MoU aktif</p>
                </div>
            </div>
        </div>

        <!-- BENTO CARD 1: TABEL ANTREAN VERIFIKASI CEPAT -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-4 rounded-full bg-brand-navy-900"></span>
                        <h2 class="text-lg font-black text-slate-900 tracking-tight">Peluang Magang Menargetkan {{ $program?->name }}</h2>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Tinjau kesesuaian profil kompetensi dan nomor bukti kerja sama industri.</p>
                </div>
                <a href="{{ route('admin-prodi.verifikasi.index') }}" 
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-brand-navy-900 hover:bg-brand-navy-950 text-white font-bold text-xs shadow-md shadow-brand-navy-950/20 transition shrink-0">
                    <span>Kelola Seluruh Antrean Verifikasi &rarr;</span>
                </a>
            </div>

            @if ($recentOpportunities->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50/80 text-slate-700 text-3xs font-extrabold uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4">Posisi & Perusahaan</th>
                                <th class="px-6 py-4">Nomor Surat / Bukti</th>
                                <th class="px-6 py-4">Batas Waktu</th>
                                <th class="px-6 py-4">Status Verifikasi</th>
                                <th class="px-6 py-4 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @foreach ($recentOpportunities as $opp)
                                @php
                                    $pivot = $opp->programs->firstWhere('id', $program->id)?->pivot;
                                    $vstatus = $pivot->verification_status ?? 'menunggu';
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-6 py-4 max-w-xs font-semibold text-slate-900">
                                        <p class="font-extrabold text-sm text-slate-900 truncate">{{ $opp->title }}</p>
                                        <span class="text-2xs font-medium text-slate-500">{{ $opp->company->name }}</span>
                                    </td>
                                    <td class="px-6 py-4 max-w-xs">
                                        <span class="font-mono text-2xs text-slate-700 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200 inline-block truncate max-w-full">
                                            {{ $opp->source_note ?? 'Tidak ada surat' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-2xs font-semibold text-slate-700">
                                        {{ $opp->application_deadline->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($vstatus === 'disetujui')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-3xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Disetujui
                                            </span>
                                        @elseif ($vstatus === 'ditolak')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-3xs font-extrabold bg-rose-100 text-rose-800 border border-rose-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Ditolak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-3xs font-extrabold bg-amber-100 text-amber-900 border border-amber-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Menunggu
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="{{ route('admin-prodi.verifikasi.show', $opp->id) }}" 
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-slate-200 hover:border-brand-navy-300 hover:bg-brand-navy-50 text-brand-navy-800 font-bold text-xs transition">
                                            <span>Tinjau</span>
                                            <span>&rarr;</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8 text-center text-xs text-slate-500 italic">
                    Belum ada peluang magang yang terdaftar untuk program studi ini.
                </div>
            @endif
        </div>

        <!-- BENTO CARD 2: PANTAUAN MINAT & LAMARAN MAHASISWA -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 sm:p-8 border-b border-slate-100">
                <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-4 rounded-full bg-brand-corporate-600"></span>
                            <h2 class="text-lg font-black text-slate-900 tracking-tight">Pantauan Minat & Lamaran Mahasiswa</h2>
                            <span class="text-3xs bg-brand-corporate-50 text-brand-corporate-700 border border-brand-corporate-200 font-extrabold px-2.5 py-0.5 rounded-full">
                                Alur Tindak Lanjut
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Agregasi rekam jejak mandiri mahasiswa {{ $program?->name }} pada lowongan mitra industri.</p>
                    </div>
                </div>

                <!-- 4 METRIK RINGKAS LAMARAN -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200">
                        <p class="text-3xs font-bold uppercase tracking-wider text-slate-400">Mahasiswa Mengikuti Seleksi</p>
                        <p class="text-2xl font-black text-slate-900 mt-1">{{ $studentApplicationStats['total_students_applied'] }} <span class="text-xs font-semibold text-slate-500">Orang</span></p>
                    </div>
                    <div class="p-4 bg-blue-50/80 rounded-2xl border border-blue-200">
                        <p class="text-3xs font-bold uppercase tracking-wider text-blue-700">Sudah Submit ke Mitra</p>
                        <p class="text-2xl font-black text-blue-900 mt-1">{{ $studentApplicationStats['dicatat'] }} <span class="text-xs font-semibold text-blue-700">Lamaran</span></p>
                    </div>
                    <div class="p-4 bg-amber-50/80 rounded-2xl border border-amber-200">
                        <p class="text-3xs font-bold uppercase tracking-wider text-amber-700">Tahap Interview / Seleksi</p>
                        <p class="text-2xl font-black text-amber-900 mt-1">{{ $studentApplicationStats['proses'] }} <span class="text-xs font-semibold text-amber-700">Lamaran</span></p>
                    </div>
                    <div class="p-4 bg-emerald-50/80 rounded-2xl border border-emerald-200">
                        <p class="text-3xs font-bold uppercase tracking-wider text-emerald-700">Selesai / Terkonfirmasi</p>
                        <p class="text-2xl font-black text-emerald-900 mt-1">{{ $studentApplicationStats['selesai'] }} <span class="text-xs font-semibold text-emerald-700">Mahasiswa</span></p>
                    </div>
                </div>
            </div>

            @if ($recentStudentApplications->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50/80 text-slate-700 text-3xs font-extrabold uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4">Mahasiswa</th>
                                <th class="px-6 py-4">Peluang & Mitra</th>
                                <th class="px-6 py-4">Status Lamaran</th>
                                <th class="px-6 py-4">No. Registrasi / Tanggal</th>
                                <th class="px-6 py-4">Catatan Mahasiswa</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @foreach ($recentStudentApplications as $app)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-6 py-4 font-semibold text-slate-900">
                                        <p class="font-extrabold text-sm text-slate-900">{{ $app->user->name }}</p>
                                        <span class="text-2xs text-slate-500 font-mono">{{ $app->user->studentProfile?->nim ?? '-' }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('peluang.show', $app->opportunity->id) }}" class="font-bold text-slate-900 hover:text-brand-corporate-600 transition block">
                                            {{ $app->opportunity->title }}
                                        </a>
                                        <span class="text-2xs text-slate-500 block">{{ $app->opportunity->company->name }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-3xs font-extrabold border {{ $app->status_badge_class }}">
                                            {{ $app->status_label }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-2xs">
                                        @if ($app->application_number)
                                            <span class="font-mono bg-slate-100 px-2 py-0.5 rounded-md border border-slate-200 block w-fit mb-1 font-bold text-slate-800">{{ $app->application_number }}</span>
                                        @endif
                                        <span class="text-slate-400 font-mono text-3xs">{{ $app->applied_at ? $app->applied_at->format('d M Y') : 'Belum submit' }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-2xs text-slate-600 max-w-xs">
                                        <p class="truncate italic" title="{{ $app->notes }}">{{ $app->notes ?? '-' }}</p>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8 text-center text-xs text-slate-500 italic">
                    Belum ada catatan tindak lanjut pendaftaran dari mahasiswa program studi ini.
                </div>
            @endif
        </div>

        <!-- BENTO CARD 3: MODUL VERIFIKASI ATURAN & KERJA SAMA (2 KOLOM) -->
        <div class="grid md:grid-cols-2 gap-6">
            <div class="p-6 sm:p-8 bg-white rounded-3xl border border-slate-200 shadow-xs hover:border-brand-navy-300 transition group">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <span class="w-10 h-10 rounded-2xl bg-brand-navy-50 text-brand-navy-800 border border-brand-navy-200 flex items-center justify-center font-bold text-base shadow-xs">
                            ⚖️
                        </span>
                        <h2 class="text-base font-extrabold text-slate-900 group-hover:text-brand-navy-900 transition">Verifikasi Aturan Akademik (Rule Sets)</h2>
                    </div>
                    <span class="text-3xs bg-brand-navy-50 text-brand-navy-800 border border-brand-navy-200 font-extrabold px-2.5 py-0.5 rounded-full">
                        Irisan 3
                    </span>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                    Admin prodi memverifikasi syarat SKS minimum, semester, atau prasyarat mata kuliah magang. Setiap perubahan disimpan dengan riwayat versi, nama penyetuju, dan tanggal berlaku.
                </p>
                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 text-2xs text-slate-600 flex items-center gap-2 font-medium">
                    <span class="text-brand-teal-600 font-bold">✓</span>
                    <span>Pembatasan server aktif: Admin hanya dapat menyetujui aturan untuk prodi Sistem Informasi UIN Suska Riau.</span>
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white rounded-3xl border border-slate-200 shadow-xs hover:border-brand-teal-300 transition group">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <span class="w-10 h-10 rounded-2xl bg-brand-teal-50 text-brand-teal-800 border border-brand-teal-200 flex items-center justify-center font-bold text-base shadow-xs">
                            🔍
                        </span>
                        <h2 class="text-base font-extrabold text-slate-900 group-hover:text-brand-teal-800 transition">Verifikasi Peluang Terkait Prodi</h2>
                    </div>
                    <span class="text-3xs bg-brand-teal-50 text-brand-teal-800 border border-brand-teal-200 font-extrabold px-2.5 py-0.5 rounded-full">
                        Irisan 2
                    </span>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                    Meninjau lowongan mitra yang menargetkan mahasiswa prodi ini, memeriksa bukti kerja sama, dan menetapkan status pengakuan magang.
                </p>
                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 text-2xs text-slate-600 flex items-center gap-2 font-medium">
                    <span class="text-brand-teal-600 font-bold">✓</span>
                    <span>Status: Fondasi entitas database telah siap untuk menerima relasi lowongan.</span>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
