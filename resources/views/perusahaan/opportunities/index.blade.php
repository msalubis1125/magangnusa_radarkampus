<x-app-layout title="Kelola Lowongan Magang — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Flash Message Notification -->
        @if (session('status'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-base">✅</span>
                    <span>{{ session('status') }}</span>
                </div>
            </div>
        @endif

        <!-- Header Section -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-3xs font-extrabold uppercase tracking-wider text-brand-corporate-700 bg-brand-corporate-50 px-2.5 py-0.5 rounded-full border border-brand-corporate-200">
                        {{ $company->name }}
                    </span>
                    <span class="text-3xs bg-amber-50 text-amber-700 border border-amber-200 font-bold px-2 py-0.5 rounded-full">
                        DATA SIMULASI
                    </span>
                </div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Kelola Seluruh Lowongan Magang</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Pantau status publikasi, kuota, pelamar masuk, dan buka/tutup posisi magang perusahaan Anda.
                </p>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('perusahaan.peluang.create') }}" 
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-brand-corporate-600 hover:bg-brand-corporate-700 text-white font-extrabold text-xs shadow-md shadow-brand-corporate-600/20 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Pasang Lowongan Baru</span>
                </a>
            </div>
        </div>

        <!-- Metric Badges Bento -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs hover:-translate-y-0.5 hover:shadow-md transition">
                <p class="text-3xs font-extrabold text-slate-400 uppercase tracking-wider">Total Lowongan</p>
                <p class="text-2xl font-black text-slate-900 mt-1">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs hover:-translate-y-0.5 hover:shadow-md transition">
                <p class="text-3xs font-extrabold text-emerald-600 uppercase tracking-wider">Lowongan Aktif</p>
                <p class="text-2xl font-black text-emerald-600 mt-1">{{ $stats['active'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs hover:-translate-y-0.5 hover:shadow-md transition">
                <p class="text-3xs font-extrabold text-slate-400 uppercase tracking-wider">Ditutup / Selesai</p>
                <p class="text-2xl font-black text-slate-700 mt-1">{{ $stats['closed'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs hover:-translate-y-0.5 hover:shadow-md transition">
                <p class="text-3xs font-extrabold text-brand-corporate-600 uppercase tracking-wider">Semua Jurusan</p>
                <p class="text-2xl font-black text-brand-corporate-600 mt-1">{{ $stats['all_majors'] }}</p>
            </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2 w-full sm:w-auto overflow-x-auto pb-1 sm:pb-0">
                <a href="{{ route('perusahaan.peluang.index') }}" 
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ !request('status') ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua
                </a>
                <a href="{{ route('perusahaan.peluang.index', ['status' => 'aktif']) }}" 
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ request('status') === 'aktif' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Aktif
                </a>
                <a href="{{ route('perusahaan.peluang.index', ['status' => 'tutup']) }}" 
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ request('status') === 'tutup' ? 'bg-slate-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Ditutup
                </a>
            </div>

            <form method="GET" action="{{ route('perusahaan.peluang.index') }}" class="w-full sm:w-72 flex items-center gap-2">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="relative w-full">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari posisi atau kota..."
                        class="w-full pl-9 pr-3 py-1.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                    Cari
                </button>
            </form>
        </div>

        <!-- Tabel Daftar Lowongan -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-3xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-3.5 px-4 sm:px-6">Posisi & Kualifikasi Jurusan</th>
                            <th class="py-3.5 px-4">Model & Penempatan</th>
                            <th class="py-3.5 px-4 text-center">Pelamar / Kuota</th>
                            <th class="py-3.5 px-4 text-center">Status Lowongan</th>
                            <th class="py-3.5 px-4 sm:px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($opportunities as $opp)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-4 px-4 sm:px-6 min-w-0 max-w-xs">
                                    <div class="font-extrabold text-slate-900 text-sm truncate">{{ $opp->title }}</div>
                                    <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                        @if ($opp->is_all_majors)
                                            <span class="inline-flex items-center text-3xs font-bold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                ✨ Terbuka Semua Jurusan
                                            </span>
                                        @else
                                            @foreach ($opp->programs->take(2) as $p)
                                                <span class="inline-flex items-center text-4xs font-semibold px-1.5 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                    {{ $p->name }}
                                                </span>
                                            @endforeach
                                            @if ($opp->programs->count() > 2)
                                                <span class="text-4xs text-slate-400 font-mono">+{{ $opp->programs->count() - 2 }} jurusan</span>
                                            @endif
                                        @endif
                                    </div>
                                    <div class="text-3xs mt-1">
                                        @if ($opp->isExpired())
                                            <span class="font-bold text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded border border-rose-200">
                                                ⚠️ Kadaluarsa: {{ $opp->application_deadline->format('d M Y') }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">
                                                Batas: {{ $opp->application_deadline ? $opp->application_deadline->format('d M Y') : 'Tanpa batas' }}
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td class="py-4 px-4 whitespace-nowrap">
                                    <div class="flex items-center gap-1.5 font-bold text-slate-800">
                                        @if ($opp->work_mode === 'wfo')
                                            <span class="w-2 h-2 rounded-full bg-blue-600"></span> WFO (On-Site)
                                        @elseif ($opp->work_mode === 'hybrid')
                                            <span class="w-2 h-2 rounded-full bg-amber-500"></span> Hybrid
                                        @else
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Remote / WFH
                                        @endif
                                    </div>
                                    <div class="text-2xs text-slate-500 mt-0.5">📍 {{ $opp->location }}</div>
                                    @if ($opp->latitude && $opp->longitude)
                                        <div class="text-4xs font-mono text-indigo-600 mt-0.5">🌐 Leaflet GIS Aktif</div>
                                    @endif
                                </td>

                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-baseline gap-1">
                                        <span class="font-extrabold text-slate-900 text-sm">{{ $opp->application_logs_count }}</span>
                                        <span class="text-3xs text-slate-400">/ {{ $opp->quota }} mhs</span>
                                    </div>
                                    <div class="text-3xs mt-0.5">
                                        <a href="{{ route('perusahaan.pelamar.index') }}" class="text-indigo-600 hover:underline font-semibold">
                                            Lihat Seleksi &rarr;
                                        </a>
                                    </div>
                                </td>

                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    @if ($opp->isExpired())
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-3xs font-extrabold bg-rose-100 text-rose-800 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            KADALUARSA
                                        </span>
                                    @elseif ($opp->status === 'aktif')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-3xs font-extrabold bg-emerald-100 text-emerald-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            AKTIF
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-3xs font-extrabold bg-slate-200 text-slate-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            DITUTUP
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 px-4 sm:px-6 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <!-- Perpanjang Tenggat (Jika kadaluarsa / ingin tambah hari) -->
                                        <form method="POST" action="{{ route('perusahaan.peluang.extend', $opp->id) }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="extension_days" value="14">
                                            <button type="submit" 
                                                title="Perpanjang batas pendaftaran 14 hari ke depan"
                                                class="px-2.5 py-1.5 rounded-lg border border-purple-200 bg-purple-50 hover:bg-purple-100 text-purple-800 text-3xs font-bold transition flex items-center gap-1">
                                                <span>🔄</span>
                                                <span>Perpanjang</span>
                                            </button>
                                        </form>

                                        <!-- Toggle Status Aktif / Tutup -->
                                        <form method="POST" action="{{ route('perusahaan.peluang.toggle-status', $opp->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                title="{{ $opp->status === 'aktif' ? 'Tutup Lowongan' : 'Aktifkan Kembali' }}"
                                                class="px-2.5 py-1.5 rounded-lg border text-3xs font-bold transition {{ $opp->status === 'aktif' ? 'border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'border-emerald-300 bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                                                {{ $opp->status === 'aktif' ? 'Tutup' : 'Buka' }}
                                            </button>
                                        </form>

                                        <!-- Edit -->
                                        <a href="{{ route('perusahaan.peluang.edit', $opp->id) }}" 
                                            class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-3xs font-bold transition">
                                            Edit
                                        </a>

                                        <!-- Lihat Publik -->
                                        <a href="{{ route('peluang.show', $opp->id) }}" target="_blank"
                                            class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-indigo-600 text-3xs font-bold transition">
                                            Lihat
                                        </a>

                                        <!-- Hapus -->
                                        <form method="POST" action="{{ route('perusahaan.peluang.destroy', $opp->id) }}" 
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan {{ addslashes($opp->title) }}? Tindakan ini tidak dapat dibatalkan.');" 
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                title="Hapus Lowongan"
                                                class="px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-3xs font-bold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-400">
                                    <div class="text-3xl mb-2">💼</div>
                                    <p class="font-bold text-sm text-slate-600">Belum ada lowongan magang ditemukan.</p>
                                    <p class="text-xs text-slate-400 mt-1">Mulai terbitkan lowongan baru untuk menarik talenta mahasiswa terbaik.</p>
                                    <div class="mt-4">
                                        <a href="{{ route('perusahaan.peluang.create') }}" 
                                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-600 text-white font-bold text-xs shadow-xs hover:bg-indigo-700 transition">
                                            + Pasang Lowongan Baru
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($opportunities->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $opportunities->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
