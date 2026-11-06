<x-app-layout title="Dashboard Perusahaan — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Scope Perusahaan -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-800">
                            Peran: {{ $user->role_label }}
                        </span>
                        <span class="text-xs bg-amber-100 text-amber-800 font-medium px-2 py-0.5 rounded">
                            DATA SIMULASI
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ $user->name }}</h1>
                    <p class="text-sm text-slate-500 font-mono mt-0.5">{{ $user->email }} · {{ $user->phone }}</p>
                </div>

                <div class="p-4 bg-purple-50/70 border border-purple-200 rounded-xl text-left sm:text-right">
                    <p class="text-xs text-purple-800 font-medium">Perusahaan Mitra Terkait (Server Scope)</p>
                    <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $company?->name ?? 'PT Teknologi Nusantara Solusi' }}</p>
                    <p class="text-xs text-slate-600 mb-2">{{ $company?->industry ?? 'Teknologi Informasi & Perangkat Lunak' }}</p>
                    <a href="{{ route('perusahaan.profil.edit') }}" 
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg border border-purple-300 bg-white hover:bg-purple-100 text-purple-900 text-3xs font-bold transition">
                        ⚙️ Atur Profil & Kebijakan
                    </a>
                </div>
            </div>

            <!-- Kartu Metrik Perusahaan -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-8 pt-6 border-t border-slate-100">
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Lowongan Diterbitkan</p>
                    <p class="text-2xl font-bold text-indigo-600 mt-0.5">{{ $totalCount }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Lowongan Aktif</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-0.5">{{ $activeCount }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Status Kemitraan Kampus</p>
                    <p class="text-sm font-bold text-slate-800 mt-1 capitalize">{{ $company?->partnership_status ?? 'Terverifikasi' }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Penanggung Jawab</p>
                    <p class="text-xs font-bold text-slate-800 mt-1 truncate">{{ $company?->contact_person ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Tabel Manajemen Lowongan Perusahaan -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Daftar Lowongan Magang Perusahaan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola lowongan, seleksi pelamar masuk, dan pantau status verifikasi program studi.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('perusahaan.pelamar.index') }}" 
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white font-semibold text-xs shadow-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span>Kelola Pelamar Masuk</span>
                    </a>
                    <a href="{{ route('perusahaan.peluang.create') }}" 
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Terbitkan Lowongan Baru</span>
                    </a>
                </div>
            </div>

            @if ($opportunities->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 text-2xs uppercase border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-3">Posisi Magang</th>
                                <th class="px-4 py-3">Mode & Kuota</th>
                                <th class="px-4 py-3">Batas Waktu</th>
                                <th class="px-4 py-3">Status Lowongan</th>
                                <th class="px-4 py-3">Verifikasi Prodi</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($opportunities as $opp)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="px-4 py-3 font-semibold text-slate-900 max-w-xs">
                                        <div class="truncate" title="{{ $opp->title }}">{{ $opp->title }}</div>
                                        <span class="text-2xs text-slate-400 font-mono">{{ $opp->source_note ?? 'Tanpa nomor surat' }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span>{{ $opp->work_mode_label }}</span>
                                        <span class="text-2xs text-slate-400 block">{{ $opp->quota }} orang</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="{{ $opp->is_deadline_passed ? 'text-rose-600 font-bold' : 'text-slate-800' }}">
                                            {{ $opp->application_deadline->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($opp->status === 'aktif')
                                            <span class="px-2 py-0.5 rounded text-2xs font-semibold bg-emerald-100 text-emerald-800">Aktif</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-2xs font-semibold bg-slate-100 text-slate-700">Ditutup</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="space-y-1">
                                            @foreach ($opp->programs as $prog)
                                                @php
                                                    $vstatus = $prog->pivot->verification_status ?? 'menunggu';
                                                @endphp
                                                <div class="flex items-center gap-1.5 text-2xs">
                                                    <span class="font-medium text-slate-700">{{ $prog->code ?? $prog->name }}:</span>
                                                    @if ($vstatus === 'disetujui')
                                                        <span class="px-1.5 py-0.2 rounded bg-emerald-100 text-emerald-800 font-semibold">Disetujui</span>
                                                    @elseif ($vstatus === 'ditolak')
                                                        <span class="px-1.5 py-0.2 rounded bg-rose-100 text-rose-800 font-semibold">Ditolak</span>
                                                    @else
                                                        <span class="px-1.5 py-0.2 rounded bg-amber-100 text-amber-800 font-semibold">Menunggu</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                        <a href="{{ route('peluang.show', $opp->id) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 font-semibold">Lihat</a>
                                        <a href="{{ route('perusahaan.peluang.edit', $opp->id) }}" class="text-slate-600 hover:text-slate-900 font-semibold">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8 text-center bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 mb-3">Belum ada lowongan magang yang diterbitkan oleh perusahaan Anda.</p>
                    <a href="{{ route('perusahaan.peluang.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-xs font-semibold">
                        Buat Lowongan Pertama
                    </a>
                </div>
            @endif
        </div>

        <!-- Ruang Lingkup Wewenang Perusahaan -->
        <div class="grid md:grid-cols-2 gap-6">
            <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900">Manajemen Peluang Magang</h2>
                    <span class="text-2xs bg-indigo-50 text-indigo-600 font-semibold px-2 py-0.5 rounded-full">Irisan 2</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Perusahaan dapat mendaftarkan posisi magang, persyaratan kualifikasi industri, batas tanggal penutupan, serta tautan langsung ke sistem pendaftaran resmi perusahaan.
                </p>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 text-xs text-slate-500">
                    Pembatasan server aktif: Perusahaan hanya dapat mengelola lowongan miliknya sendiri.
                </div>
            </div>

            <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900">Batasan Aturan Akademik</h2>
                    <span class="text-2xs bg-purple-50 text-purple-700 font-semibold px-2 py-0.5 rounded-full">Prinsip Sistem</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Sesuai spesifikasi, admin perusahaan tidak dapat menerbitkan label kelayakan akademik kampus atau mengubah aturan prodi atas nama universitas.
                </p>
                <div class="p-3 bg-purple-50 rounded-lg border border-purple-200 text-xs text-purple-800">
                    Syarat perusahaan ditampilkan terpisah dari syarat akademik prodi.
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
