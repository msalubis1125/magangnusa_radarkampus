<x-app-layout title="Dashboard Admin Prodi — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Scope Admin Prodi -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                            Peran: {{ $user->role_label }}
                        </span>
                        <span class="text-xs bg-amber-100 text-amber-800 font-medium px-2 py-0.5 rounded">
                            DATA SIMULASI
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ $user->name }}</h1>
                    <p class="text-sm text-slate-500 font-mono mt-0.5">{{ $user->email }} · {{ $user->phone }}</p>
                </div>

                <div class="p-4 bg-emerald-50/70 border border-emerald-200 rounded-xl text-left sm:text-right">
                    <p class="text-xs text-emerald-800 font-medium">Cakupan Wewenang (Scoping Server-Side)</p>
                    <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $program?->name ?? 'Sistem Informasi (S1)' }}</p>
                    <p class="text-xs text-slate-600">{{ $institution?->name ?? 'UIN Sultan Syarif Kasim Riau' }}</p>
                </div>
            </div>

            <!-- Kartu Metrik Cakupan Prodi -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-8 pt-6 border-t border-slate-100">
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Mahasiswa Terdata di Prodi</p>
                    <p class="text-xl font-bold text-slate-900 mt-0.5">{{ $studentCount }} Mahasiswa</p>
                </div>
                <div class="p-4 bg-amber-50 rounded-xl border border-amber-200">
                    <p class="text-xs text-amber-800 font-medium">Menunggu Verifikasi</p>
                    <p class="text-2xl font-bold text-amber-900 mt-0.5">{{ $pendingVerificationCount }}</p>
                </div>
                <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-200">
                    <p class="text-xs text-emerald-800 font-medium">Telah Disahkan Prodi</p>
                    <p class="text-2xl font-bold text-emerald-900 mt-0.5">{{ $approvedCount }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Status Kerja Sama Kampus</p>
                    <p class="text-sm font-bold text-emerald-600 mt-1 capitalize">{{ $institution?->partnership_status ?? 'Terverifikasi' }}</p>
                </div>
            </div>
        </div>

        <!-- Tabel Antrean Verifikasi Cepat -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Peluang Magang Menargetkan {{ $program?->name }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Tinjau kesesuaian profil kompetensi dan nomor bukti kerja sama industri.</p>
                </div>
                <a href="{{ route('admin-prodi.verifikasi.index') }}" 
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition">
                    <span>Kelola Seluruh Antrean Verifikasi &rarr;</span>
                </a>
            </div>

            @if ($recentOpportunities->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 text-2xs uppercase border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-3">Posisi & Perusahaan</th>
                                <th class="px-4 py-3">Nomor Surat / Bukti</th>
                                <th class="px-4 py-3">Batas Waktu</th>
                                <th class="px-4 py-3">Status Verifikasi</th>
                                <th class="px-4 py-3 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($recentOpportunities as $opp)
                                @php
                                    $pivot = $opp->programs->firstWhere('id', $program->id)?->pivot;
                                    $vstatus = $pivot->verification_status ?? 'menunggu';
                                @endphp
                                <tr class="hover:bg-slate-50/50">
                                    <td class="px-4 py-3 max-w-xs font-semibold text-slate-900">
                                        <p class="truncate">{{ $opp->title }}</p>
                                        <span class="text-2xs font-normal text-slate-500">{{ $opp->company->name }}</span>
                                    </td>
                                    <td class="px-4 py-3 max-w-xs">
                                        <span class="font-mono text-2xs text-slate-700 truncate block">
                                            {{ $opp->source_note ?? 'Tidak ada surat' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-2xs">
                                        {{ $opp->application_deadline->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($vstatus === 'disetujui')
                                            <span class="px-2 py-0.5 rounded text-2xs font-bold bg-emerald-100 text-emerald-800">Disetujui</span>
                                        @elseif ($vstatus === 'ditolak')
                                            <span class="px-2 py-0.5 rounded text-2xs font-bold bg-rose-100 text-rose-800">Ditolak</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-2xs font-bold bg-amber-100 text-amber-900">Menunggu</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('admin-prodi.verifikasi.show', $opp->id) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold text-xs">
                                            Tinjau &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-xs text-slate-500 italic">Belum ada peluang magang yang terdaftar untuk program studi ini.</p>
            @endif
        </div>

        <!-- Ringkasan Pelacakan Tindak Lanjut Lamaran Mahasiswa (Irisan 4) -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-lg font-bold text-slate-900">Pantauan Minat & Lamaran Mahasiswa</h2>
                        <span class="text-2xs bg-blue-100 text-blue-800 font-semibold px-2 py-0.5 rounded-full">Alur Tindak Lanjut</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Agregasi rekam jejak mandiri mahasiswa {{ $program?->name }} pada lowongan mitra industri.</p>
                </div>
            </div>

            <!-- Metrik Ringkas Lamaran Mahasiswa -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Mahasiswa Mengikuti Seleksi</p>
                    <p class="text-xl font-bold text-slate-900 mt-0.5">{{ $studentApplicationStats['total_students_applied'] }} Orang</p>
                </div>
                <div class="p-4 bg-blue-50 rounded-xl border border-blue-200">
                    <p class="text-xs text-blue-700 font-medium">Sudah Submit ke Mitra</p>
                    <p class="text-xl font-bold text-blue-900 mt-0.5">{{ $studentApplicationStats['dicatat'] }} Lamaran</p>
                </div>
                <div class="p-4 bg-amber-50 rounded-xl border border-amber-200">
                    <p class="text-xs text-amber-700 font-medium">Tahap Interview / Seleksi</p>
                    <p class="text-xl font-bold text-amber-900 mt-0.5">{{ $studentApplicationStats['proses'] }} Lamaran</p>
                </div>
                <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-200">
                    <p class="text-xs text-emerald-700 font-medium">Selesai / Terkonfirmasi</p>
                    <p class="text-xl font-bold text-emerald-900 mt-0.5">{{ $studentApplicationStats['selesai'] }} Mahasiswa</p>
                </div>
            </div>

            @if ($recentStudentApplications->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 text-2xs uppercase border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-3">Mahasiswa</th>
                                <th class="px-4 py-3">Peluang & Mitra</th>
                                <th class="px-4 py-3">Status Lamaran</th>
                                <th class="px-4 py-3">No. Registrasi / Tanggal</th>
                                <th class="px-4 py-3">Catatan Mahasiswa</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($recentStudentApplications as $app)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="px-4 py-3 font-semibold text-slate-900">
                                        <p>{{ $app->user->name }}</p>
                                        <span class="text-2xs text-slate-500 font-mono">{{ $app->user->studentProfile?->nim ?? '-' }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('peluang.show', $app->opportunity->id) }}" class="font-semibold text-slate-900 hover:text-indigo-600">
                                            {{ $app->opportunity->title }}
                                        </a>
                                        <span class="text-2xs text-slate-500 block">{{ $app->opportunity->company->name }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-0.5 rounded text-2xs font-bold border {{ $app->status_badge_class }}">
                                            {{ $app->status_label }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-2xs">
                                        @if ($app->application_number)
                                            <span class="font-mono bg-slate-100 px-1.5 py-0.5 rounded block w-fit mb-0.5">{{ $app->application_number }}</span>
                                        @endif
                                        <span class="text-slate-400">{{ $app->applied_at ? $app->applied_at->format('d M Y') : 'Belum submit' }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-2xs text-slate-600 max-w-xs">
                                        <p class="truncate" title="{{ $app->notes }}">{{ $app->notes ?? '-' }}</p>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-xs text-slate-500 italic p-4 bg-slate-50 rounded-xl border border-slate-150">
                    Belum ada catatan tindak lanjut pendaftaran dari mahasiswa program studi ini.
                </p>
            @endif
        </div>

        <!-- Modul Admin Prodi yang Akan Datang -->
        <div class="grid md:grid-cols-2 gap-6">
            <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900">Verifikasi Aturan Akademik (Rule Sets)</h2>
                    <span class="text-2xs bg-indigo-50 text-indigo-600 font-semibold px-2 py-0.5 rounded-full">Irisan 3</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Admin prodi memverifikasi syarat SKS minimum, semester, atau prasyarat mata kuliah magang. Setiap perubahan disimpan dengan riwayat versi, nama penyetuju, dan tanggal berlaku.
                </p>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 text-xs text-slate-500">
                    Pembatasan server aktif: Admin hanya dapat menyetujui aturan untuk prodi Sistem Informasi UIN Suska Riau.
                </div>
            </div>

            <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900">Verifikasi Peluang Terkait Prodi</h2>
                    <span class="text-2xs bg-indigo-50 text-indigo-600 font-semibold px-2 py-0.5 rounded-full">Irisan 2</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Meninjau lowongan mitra yang menargetkan mahasiswa prodi ini, memeriksa bukti kerja sama, dan menetapkan status pengakuan magang.
                </p>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 text-xs text-slate-500">
                    Status: Fondasi entitas database telah siap untuk menerima relasi lowongan.
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
