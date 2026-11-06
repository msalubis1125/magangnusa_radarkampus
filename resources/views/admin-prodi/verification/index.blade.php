<x-app-layout title="Antrean Verifikasi Lowongan — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-xs text-slate-500 mb-6 gap-2 items-center">
            <a href="{{ route('admin-prodi.dashboard') }}" class="hover:text-indigo-600">Dashboard Admin Prodi</a>
            <span>/</span>
            <span class="text-slate-800 font-medium">Antrean Verifikasi Peluang</span>
        </nav>

        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                            {{ $program->name }}
                        </span>
                        <span class="text-xs bg-slate-100 text-slate-700 font-medium px-2 py-0.5 rounded">
                            {{ $program->institution->code }}
                        </span>
                    </div>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Antrean Verifikasi Peluang Magang</h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Tinjau keabsahan lowongan mitra industri, periksa bukti kerja sama, dan tetapkan status persetujuan untuk mahasiswa program studi.
                    </p>
                </div>

                <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-xs text-amber-800 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                    <span>Menunggu Tindakan: <strong>{{ $pendingCount }}</strong> lowongan</span>
                </div>
            </div>

            <!-- Tab Filter Status Verifikasi -->
            <div class="mt-6 pt-6 border-t border-slate-100 flex flex-wrap gap-2 text-xs">
                <a href="{{ route('admin-prodi.verifikasi.index', ['status' => 'all']) }}" 
                    class="px-3.5 py-1.5 rounded-lg font-semibold transition {{ $currentFilter === 'all' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua Lowongan
                </a>
                <a href="{{ route('admin-prodi.verifikasi.index', ['status' => 'menunggu']) }}" 
                    class="px-3.5 py-1.5 rounded-lg font-semibold transition {{ $currentFilter === 'menunggu' ? 'bg-amber-600 text-white' : 'bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                    Menunggu Verifikasi ({{ $pendingCount }})
                </a>
                <a href="{{ route('admin-prodi.verifikasi.index', ['status' => 'disetujui']) }}" 
                    class="px-3.5 py-1.5 rounded-lg font-semibold transition {{ $currentFilter === 'disetujui' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                    Telah Disetujui
                </a>
                <a href="{{ route('admin-prodi.verifikasi.index', ['status' => 'ditolak']) }}" 
                    class="px-3.5 py-1.5 rounded-lg font-semibold transition {{ $currentFilter === 'ditolak' ? 'bg-rose-600 text-white' : 'bg-rose-50 text-rose-800 hover:bg-rose-100' }}">
                    Ditolak
                </a>
            </div>
        </div>

        <!-- Tabel Antrean Verifikasi -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            @if ($opportunities->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 text-2xs uppercase border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-3.5">Perusahaan & Lowongan</th>
                                <th class="px-5 py-3.5">Kemitraan Mitra</th>
                                <th class="px-5 py-3.5">Bukti / Sumber Info</th>
                                <th class="px-5 py-3.5">Tenggat</th>
                                <th class="px-5 py-3.5">Status Verifikasi Prodi</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($opportunities as $opp)
                                @php
                                    $pivot = $opp->programs->firstWhere('id', $program->id)?->pivot;
                                    $vstatus = $pivot->verification_status ?? 'menunggu';
                                @endphp
                                <tr class="hover:bg-slate-50/50">
                                    <td class="px-5 py-4 max-w-xs">
                                        <p class="font-bold text-slate-900 text-sm mb-0.5">{{ $opp->title }}</p>
                                        <p class="text-xs text-slate-500">{{ $opp->company->name }}</p>
                                        <span class="text-2xs text-indigo-600 font-medium">{{ $opp->work_mode_label }} · Kuota: {{ $opp->quota }} org</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($opp->company->partnership_status === 'terverifikasi')
                                            <span class="inline-block px-2 py-0.5 rounded text-2xs font-semibold bg-emerald-100 text-emerald-800">
                                                Mitra Terverifikasi
                                            </span>
                                        @else
                                            <span class="inline-block px-2 py-0.5 rounded text-2xs font-semibold bg-amber-100 text-amber-800">
                                                Belum Diketahui / Mandiri
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 max-w-xs">
                                        <span class="font-mono text-2xs text-slate-700 block truncate" title="{{ $opp->source_note ?? 'Tidak ada catatan' }}">
                                            {{ $opp->source_note ?? 'Tidak ada nomor surat' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="{{ $opp->is_deadline_passed ? 'text-rose-600 font-bold' : 'text-slate-700' }}">
                                            {{ $opp->application_deadline->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($vstatus === 'disetujui')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-2xs font-bold bg-emerald-100 text-emerald-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Disetujui
                                            </span>
                                        @elseif ($vstatus === 'ditolak')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-2xs font-bold bg-rose-100 text-rose-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span> Ditolak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-2xs font-bold bg-amber-100 text-amber-900 animate-pulse">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span> Menunggu Verifikasi
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <a href="{{ route('admin-prodi.verifikasi.show', $opp->id) }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-600 hover:text-white text-indigo-700 font-semibold text-xs transition border border-indigo-200 hover:border-transparent">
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
