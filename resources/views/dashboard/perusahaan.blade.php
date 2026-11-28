<x-app-layout title="Dashboard Perusahaan — MAGANGNUSA">
    <div class="py-6 sm:py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
        
        <!-- 1. Bento Hero: Header Identitas & Profil Mitra Industri -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            
            <!-- Bento Card Kiri: Identitas Akun & Peran Mitra (Col 7) -->
            <div class="lg:col-span-7 backdrop-blur-md bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-3 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-2xs font-extrabold bg-purple-100 text-purple-800 border border-purple-200">
                            🏢 {{ $user->role_label }}
                        </span>
                        <span class="text-4xs bg-amber-100 text-amber-900 font-extrabold px-2.5 py-0.5 rounded-full border border-amber-200">
                            DATA SIMULASI
                        </span>
                    </div>
                    
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $user->name }}</h1>
                    <p class="text-xs sm:text-sm text-slate-500 font-mono mt-1">{{ $user->email }} · {{ $user->phone }}</p>
                </div>

                <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
                    <span class="text-3xs uppercase font-extrabold tracking-wider text-slate-400">Portal Industri Magang Mandiri</span>
                    <span class="text-2xs font-bold text-indigo-600">Terhubung ke SIAKAD Kampus</span>
                </div>
            </div>

            <!-- Bento Card Kanan: Entitas Perusahaan Terikat (Col 5) -->
            <div class="lg:col-span-5 relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-indigo-950 to-purple-950 text-white p-6 sm:p-8 shadow-md flex flex-col justify-between">
                <div class="absolute -right-12 -bottom-12 w-48 h-48 bg-purple-500/20 rounded-full blur-2xl pointer-events-none"></div>

                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-4xs uppercase tracking-wider text-purple-300 font-extrabold">Perusahaan Mitra Terkait</span>
                        <span class="px-2 py-0.5 rounded-full text-4xs font-bold bg-white/10 text-purple-200 border border-white/10">
                            Scope Aktif
                        </span>
                    </div>
                    <h2 class="font-black text-white text-lg sm:text-xl tracking-tight mt-1">{{ $company?->name ?? 'PT Teknologi Nusantara Solusi' }}</h2>
                    <p class="text-xs text-purple-200/90 mt-0.5">{{ $company?->industry ?? 'Teknologi Informasi & Perangkat Lunak' }}</p>
                </div>

                <div class="relative z-10 mt-6 pt-4 border-t border-white/10 flex items-center justify-between">
                    <span class="text-3xs text-purple-200">Mode: <strong>{{ $company?->default_work_mode ? strtoupper($company->default_work_mode) : 'HYBRID' }}</strong></span>
                    <a href="{{ route('perusahaan.profil.edit') }}" 
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white hover:bg-purple-50 text-purple-950 text-2xs font-extrabold transition shadow-xs">
                        <span>⚙️ Kelola Profil & Peta</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- 2. Bento Grid: 4 Kartu Metrik Utama Perusahaan -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            
            <div class="p-5 sm:p-6 rounded-3xl bg-white border border-slate-200/90 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-4xs font-extrabold uppercase tracking-wider text-slate-400">Total Terbit</span>
                    <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs">
                        📄
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-indigo-600 font-mono">{{ $totalCount }}</p>
                <p class="text-3xs text-slate-400 mt-1">Seluruh arsip lowongan</p>
            </div>

            <div class="p-5 sm:p-6 rounded-3xl bg-white border border-slate-200/90 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-4xs font-extrabold uppercase tracking-wider text-slate-400">Lowongan Aktif</span>
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">
                        ⚡
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-emerald-600 font-mono">{{ $activeCount }}</p>
                <p class="text-3xs text-slate-400 mt-1">Terbuka untuk pelamar</p>
            </div>

            <div class="p-5 sm:p-6 rounded-3xl bg-white border border-slate-200/90 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-4xs font-extrabold uppercase tracking-wider text-slate-400">Kemitraan Kampus</span>
                    <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-xs">
                        🛡️
                    </div>
                </div>
                <p class="text-base sm:text-lg font-black text-slate-800 capitalize mt-1">{{ $company?->partnership_status ?? 'Terverifikasi' }}</p>
                <p class="text-3xs text-slate-400 mt-1">Audit terverifikasi prodi</p>
            </div>

            <div class="p-5 sm:p-6 rounded-3xl bg-white border border-slate-200/90 shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-4xs font-extrabold uppercase tracking-wider text-slate-400">Penanggung Jawab</span>
                    <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-xs">
                        👤
                    </div>
                </div>
                <p class="text-xs sm:text-sm font-extrabold text-slate-800 truncate mt-1">{{ $company?->contact_person ?? $user->name }}</p>
                <p class="text-3xs text-slate-400 mt-1 font-mono truncate">{{ $company?->contact_email ?? $company?->contact_phone ?? $user->email }}</p>
            </div>

        </div>

        <!-- 3. Bento Section: Tabel Manajemen Lowongan Perusahaan -->
        <div class="backdrop-blur-md bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-xs space-y-6">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Daftar Lowongan Magang Perusahaan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola lowongan, seleksi pelamar masuk, dan pantau status verifikasi program studi.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('perusahaan.pelamar.index') }}" 
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-purple-700 hover:bg-purple-800 text-white font-extrabold text-xs shadow-xs hover:shadow transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span>Kelola Pelamar Masuk</span>
                    </a>
                    <a href="{{ route('perusahaan.peluang.create') }}" 
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs shadow-xs hover:shadow transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Terbitkan Lowongan Baru</span>
                    </a>
                </div>
            </div>

            @if ($opportunities->count() > 0)
                <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50/80 text-slate-700 text-3xs uppercase font-extrabold tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-3.5">Posisi Magang</th>
                                <th class="px-5 py-3.5">Mode & Kuota</th>
                                <th class="px-5 py-3.5">Batas Waktu</th>
                                <th class="px-5 py-3.5">Status Lowongan</th>
                                <th class="px-5 py-3.5">Verifikasi Prodi</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($opportunities as $opp)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="px-5 py-4 font-bold text-slate-900 max-w-xs">
                                        <div class="truncate text-xs sm:text-sm" title="{{ $opp->title }}">{{ $opp->title }}</div>
                                        <span class="text-3xs text-slate-400 font-mono block mt-0.5">{{ $opp->source_note ?? 'Tanpa nomor surat' }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="font-semibold text-slate-800">{{ $opp->work_mode_label }}</span>
                                        <span class="text-3xs text-slate-400 block mt-0.5">{{ $opp->quota }} orang</span>
                                    </td>
                                    <td class="px-5 py-4 font-mono">
                                        <span class="{{ $opp->is_deadline_passed ? 'text-rose-600 font-bold' : 'text-slate-800 font-semibold' }}">
                                            {{ $opp->application_deadline->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($opp->status === 'aktif')
                                            <span class="px-2.5 py-0.5 rounded-full text-3xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">Aktif</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-3xs font-extrabold bg-slate-100 text-slate-700 border border-slate-200">Ditutup</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="space-y-1">
                                            @foreach ($opp->programs as $prog)
                                                @php
                                                    $vstatus = $prog->pivot->verification_status ?? 'menunggu';
                                                @endphp
                                                <div class="flex items-center gap-1.5 text-3xs">
                                                    <span class="font-semibold text-slate-700">{{ $prog->code ?? $prog->name }}:</span>
                                                    @if ($vstatus === 'disetujui')
                                                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold border border-emerald-200">Disetujui</span>
                                                    @elseif ($vstatus === 'ditolak')
                                                        <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 font-bold border border-rose-200">Ditolak</span>
                                                    @else
                                                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold border border-amber-200">Menunggu</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                        <a href="{{ route('peluang.show', $opp->id) }}" target="_blank" class="px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-2xs transition">Lihat</a>
                                        <a href="{{ route('perusahaan.peluang.edit', $opp->id) }}" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-2xs transition">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8 sm:p-12 text-center bg-slate-50/70 rounded-3xl border border-slate-200">
                    <p class="text-xs text-slate-500 mb-4 font-medium">Belum ada lowongan magang yang diterbitkan oleh perusahaan Anda.</p>
                    <a href="{{ route('perusahaan.peluang.create') }}" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-xs font-extrabold shadow-xs transition">
                        Buat Lowongan Pertama
                    </a>
                </div>
            @endif
        </div>

        <!-- 4. Bento Grid: Ruang Lingkup Wewenang Perusahaan & Batasan Aturan Akademik (2 Columns) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-6 sm:p-7 bg-white rounded-3xl border border-slate-200/90 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Manajemen Peluang Magang</h2>
                        <span class="text-3xs bg-indigo-50 text-indigo-700 font-extrabold px-2.5 py-0.5 rounded-full border border-indigo-200">Irisan 2</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                        Perusahaan dapat mendaftarkan posisi magang, persyaratan kualifikasi industri, batas tanggal penutupan, serta tautan langsung ke sistem pendaftaran resmi perusahaan.
                    </p>
                </div>
                <div class="p-3.5 bg-slate-50/90 rounded-2xl border border-slate-200 text-2xs text-slate-500 font-medium">
                    🛡️ Pembatasan server aktif: Perusahaan hanya dapat mengelola lowongan miliknya sendiri.
                </div>
            </div>

            <div class="p-6 sm:p-7 bg-white rounded-3xl border border-slate-200/90 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Batasan Aturan Akademik</h2>
                        <span class="text-3xs bg-purple-50 text-purple-700 font-extrabold px-2.5 py-0.5 rounded-full border border-purple-200">Prinsip Sistem</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                        Sesuai spesifikasi, admin perusahaan tidak dapat menerbitkan label kelayakan akademik kampus atau mengubah aturan prodi atas nama universitas.
                    </p>
                </div>
                <div class="p-3.5 bg-purple-50/70 rounded-2xl border border-purple-200 text-2xs text-purple-800 font-medium">
                    🔒 Syarat perusahaan ditampilkan terpisah dari syarat akademik prodi.
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
