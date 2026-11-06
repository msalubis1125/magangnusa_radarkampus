<x-app-layout title="Antrean Verifikasi Lowongan — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Breadcrumb -->
        <nav class="flex text-xs text-slate-500 gap-2 items-center" aria-label="Breadcrumb">
            <a href="{{ route('admin-prodi.dashboard') }}" class="hover:text-brand-navy-800 font-medium">Dashboard Admin Prodi</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-800 font-bold">Antrean Verifikasi Peluang</span>
        </nav>

        <!-- Header Card -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-3xs font-extrabold uppercase tracking-wider px-3 py-1 rounded-full bg-brand-navy-50 text-brand-navy-800 border border-brand-navy-200">
                            {{ $program->name }}
                        </span>
                        <span class="text-3xs bg-slate-100 text-slate-700 font-bold px-2.5 py-0.5 rounded-full border border-slate-200">
                            {{ $program->institution->code }}
                        </span>
                    </div>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">Antrean Verifikasi Peluang Magang</h1>
                    <p class="text-xs text-slate-500">
                        Tinjau keabsahan lowongan mitra industri, periksa bukti kerja sama, dan tetapkan status persetujuan untuk mahasiswa program studi.
                    </p>
                </div>

                <div class="p-4 bg-amber-50 rounded-2xl border border-amber-200 text-xs text-amber-900 flex items-center gap-3 shrink-0 shadow-xs">
                    <span class="w-3 h-3 rounded-full bg-amber-500 animate-ping shrink-0"></span>
                    <div>
                        <span class="text-3xs uppercase font-extrabold text-amber-700 block">Status Antrean</span>
                        <span>Menunggu Tindakan: <strong>{{ $pendingCount }}</strong> lowongan</span>
                    </div>
                </div>
            </div>

            <!-- Tab Filter Status Verifikasi -->
            <div class="mt-6 pt-6 border-t border-slate-100 flex flex-wrap gap-2 text-xs">
                <a href="{{ route('admin-prodi.verifikasi.index', ['status' => 'all']) }}" 
                    class="px-4 py-2 rounded-xl font-bold transition {{ $currentFilter === 'all' ? 'bg-brand-navy-900 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua Lowongan
                </a>
                <a href="{{ route('admin-prodi.verifikasi.index', ['status' => 'menunggu']) }}" 
                    class="px-4 py-2 rounded-xl font-bold transition {{ $currentFilter === 'menunggu' ? 'bg-amber-600 text-white shadow-xs' : 'bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200' }}">
                    Menunggu Verifikasi ({{ $pendingCount }})
                </a>
                <a href="{{ route('admin-prodi.verifikasi.index', ['status' => 'disetujui']) }}" 
                    class="px-4 py-2 rounded-xl font-bold transition {{ $currentFilter === 'disetujui' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100 border border-emerald-200' }}">
                    Telah Disetujui
                </a>
                <a href="{{ route('admin-prodi.verifikasi.index', ['status' => 'ditolak']) }}" 
                    class="px-4 py-2 rounded-xl font-bold transition {{ $currentFilter === 'ditolak' ? 'bg-rose-600 text-white shadow-xs' : 'bg-rose-50 text-rose-800 hover:bg-rose-100 border border-rose-200' }}">
                    Ditolak
                </a>
            </div>
        </div>

        <!-- Tabel Antrean Verifikasi -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            @if ($opportunities->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50/80 text-slate-700 text-3xs font-extrabold uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4">Perusahaan & Lowongan</th>
                                <th class="px-6 py-4">Kemitraan Mitra</th>
                                <th class="px-6 py-4">Bukti / Sumber Info</th>
                                <th class="px-6 py-4">Tenggat</th>
                                <th class="px-6 py-4">Status Verifikasi Prodi</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @foreach ($opportunities as $opp)
                                @php
                                    $pivot = $opp->programs->firstWhere('id', $program->id)?->pivot;
                                    $vstatus = $pivot->verification_status ?? 'menunggu';
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-6 py-4 max-w-xs">
                                        <p class="font-extrabold text-slate-900 text-sm mb-0.5 truncate">{{ $opp->title }}</p>
                                        <p class="text-xs text-slate-500">{{ $opp->company->name }}</p>
                                        <span class="text-3xs text-brand-corporate-700 font-bold">{{ $opp->work_mode_label }} · Kuota: {{ $opp->quota }} org</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($opp->company->partnership_status === 'terverifikasi')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-3xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Mitra Terverifikasi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-3xs font-extrabold bg-amber-100 text-amber-800 border border-amber-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Belum Diketahui / Mandiri
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 max-w-xs">
                                        <span class="font-mono text-2xs text-slate-700 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200 block truncate" title="{{ $opp->source_note ?? 'Tidak ada catatan' }}">
                                            {{ $opp->source_note ?? 'Tidak ada nomor surat' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-semibold">
                                        <span class="{{ $opp->is_deadline_passed ? 'text-rose-600 font-bold' : 'text-slate-700' }}">
                                            {{ $opp->application_deadline->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($vstatus === 'disetujui')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-3xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Disetujui
                                            </span>
                                        @elseif ($vstatus === 'ditolak')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-3xs font-extrabold bg-rose-100 text-rose-800 border border-rose-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span> Ditolak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-3xs font-extrabold bg-amber-100 text-amber-900 border border-amber-200 animate-pulse">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span> Menunggu Verifikasi
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="{{ route('admin-prodi.verifikasi.show', $opp->id) }}"
                                            class="inline-flex items-center gap-1 px-3.5 py-2 rounded-xl bg-brand-navy-50 hover:bg-brand-navy-900 hover:text-white text-brand-navy-900 font-bold text-xs transition border border-brand-navy-200 hover:border-transparent">
                                            <span>Tinjau</span>
                                            <span>&rarr;</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-slate-100">
                    {{ $opportunities->links() }}
                </div>
            @else
                <div class="p-12 text-center text-xs text-slate-500">
                    Tidak ada lowongan dalam kategori filter ini.
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
