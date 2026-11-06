<div>
    <!-- Panel Filter dan Pencarian Interaktif -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs mb-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
            
            <!-- Input Pencarian -->
            <div class="md:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input 
                    wire:model.live.debounce.300ms="search" 
                    type="text" 
                    placeholder="Cari posisi magang, teknologi, atau nama perusahaan..." 
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
            </div>

            <!-- Filter Mode Kerja -->
            <div class="md:col-span-3">
                <select wire:model.live="workMode" class="w-full py-2.5 px-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="all">Semua Mode Kerja</option>
                    <option value="hybrid">Hybrid (Kombinasi)</option>
                    <option value="wfo">WFO (Kerja di Kantor)</option>
                    <option value="wfh">WFH (Remote / Jarak Jauh)</option>
                </select>
            </div>

            <!-- Filter Jurusan Sasaran -->
            <div class="md:col-span-3">
                <select wire:model.live="programId" class="w-full py-2.5 px-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Semua Jurusan (Nasional)</option>
                    @foreach ($programs as $prog)
                        <option value="{{ $prog->id }}">Jurusan {{ str_replace(' [DATA SIMULASI]', '', $prog->name) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tombol Reset Filter -->
            <div class="md:col-span-1 text-right">
                <button 
                    wire:click="resetFilters" 
                    type="button" 
                    title="Reset Semua Filter"
                    class="w-full py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition flex items-center justify-center gap-1 whitespace-nowrap">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>Reset</span>
                </button>
            </div>

        </div>

        <!-- Filter Cepat Status Kerja Sama -->
        <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2">
                <span class="font-medium text-slate-500">Status Kemitraan:</span>
                <button wire:click="$set('partnershipStatus', 'all')" 
                    class="px-2.5 py-1 rounded-full font-medium transition {{ $partnershipStatus === 'all' ? 'bg-indigo-600 text-white font-semibold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua
                </button>
                <button wire:click="$set('partnershipStatus', 'terverifikasi')" 
                    class="px-2.5 py-1 rounded-full font-medium transition {{ $partnershipStatus === 'terverifikasi' ? 'bg-emerald-600 text-white font-semibold' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                    Terverifikasi
                </button>
                <button wire:click="$set('partnershipStatus', 'belum_diketahui')" 
                    class="px-2.5 py-1 rounded-full font-medium transition {{ $partnershipStatus === 'belum_diketahui' ? 'bg-amber-600 text-white font-semibold' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }}">
                    Belum Diketahui
                </button>
            </div>

            <div class="text-slate-400">
                Menampilkan <strong>{{ $opportunities->total() }}</strong> peluang magang
            </div>
        </div>
    </div>

    <!-- Grid Kartu Peluang Magang -->
    @if ($opportunities->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($opportunities as $opp)
                <div class="bg-white rounded-2xl border border-slate-200 hover:border-indigo-300 hover:shadow-md transition duration-200 flex flex-col justify-between overflow-hidden">
                    
                    <div class="p-6">
                        <!-- Label Kemitraan & Status Peluang Terpisah (Section 4 Spesifikasi) -->
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <!-- 1. Status Kerja Sama -->
                            @if ($opp->company->partnership_status === 'terverifikasi')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap" title="Kerja sama institusi telah diverifikasi kampus">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Mitra Terverifikasi
                                </span>
                            @elseif ($opp->company->partnership_status === 'belum_diketahui')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 whitespace-nowrap" title="Status kemitraan institusi belum disahkan">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Kemitraan Belum Diketahui
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 whitespace-nowrap">
                                    Kemitraan Kedaluwarsa
                                </span>
                            @endif

                            <!-- 2. Status Lowongan -->
                            @if ($opp->status === 'aktif')
                                <span class="px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap">
                                    Aktif
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200 whitespace-nowrap">
                                    {{ $opp->status_label }}
                                </span>
                            @endif
                        </div>

                        <!-- Nama Perusahaan & Judul Lowongan -->
                        <p class="text-xs font-medium text-slate-500 truncate" title="{{ $opp->company->name }}">
                            {{ $opp->company->name }}
                        </p>
                        <h3 class="text-base font-bold text-slate-900 mt-1 leading-snug line-clamp-2 hover:text-indigo-600 transition">
                            <a href="{{ route('peluang.show', $opp->id) }}">
                                {{ $opp->title }}
                            </a>
                        </h3>

                        <!-- Meta Info (Mode Kerja, Lokasi, Kuota) -->
                        <div class="mt-4 flex flex-wrap gap-2 text-xs text-slate-600">
                            <span class="inline-flex items-center gap-1 bg-slate-100 px-2 py-1 rounded-md">
                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                {{ $opp->work_mode_label }}
                            </span>
                            <span class="inline-flex items-center gap-1 bg-slate-100 px-2 py-1 rounded-md">
                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                </svg>
                                {{ $opp->location }}
                            </span>
                            <span class="inline-flex items-center gap-1 bg-slate-100 px-2 py-1 rounded-md">
                                Kuota: {{ $opp->quota }} orang
                            </span>
                        </div>

                        <!-- Target Jurusan Sasaran -->
                        <div class="mt-4">
                            <p class="text-2xs text-slate-400 font-medium uppercase tracking-wider mb-1">Target Jurusan:</p>
                            <div class="flex flex-wrap gap-1">
                                @if ($opp->is_all_majors)
                                    <span class="text-2xs font-extrabold px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-300 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Terbuka Semua Jurusan</span>
                                    </span>
                                @else
                                    @php
                                        $cardJurusans = $opp->programs->map(fn($p) => preg_replace('/\s*\[.*?\]/', '', $p->name))->unique();
                                    @endphp
                                    @forelse ($cardJurusans as $jName)
                                        <span class="text-2xs font-bold px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            Jurusan {{ $jName }}
                                        </span>
                                    @empty
                                        <span class="text-2xs text-slate-400">Semua Jurusan</span>
                                    @endforelse
                                @endif
                            </div>
                        </div>

                        <!-- Deskripsi Singkat -->
                        <p class="mt-3 text-xs text-slate-600 line-clamp-3 leading-relaxed">
                            {{ $opp->description }}
                        </p>
                    </div>

                    <!-- Footer Kartu: Tenggat & Aksi -->
                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <p class="text-2xs text-slate-400">Batas Pendaftaran</p>
                            @if ($opp->is_deadline_passed)
                                <p class="font-bold text-rose-600">Telah Berakhir</p>
                            @else
                                <p class="font-bold text-slate-800">
                                    {{ $opp->application_deadline->format('d M Y') }}
                                </p>
                            @endif
                        </div>

                        <a href="{{ route('peluang.show', $opp->id) }}" 
                            class="px-3.5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-2xs transition">
                            Lihat Detail &rarr;
                        </a>
                    </div>

                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $opportunities->links() }}
        </div>
    @else
        <!-- Keadaan Kosong (Empty State) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center max-w-xl mx-auto my-8">
            <div class="w-16 h-16 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-1">Tidak Ada Peluang yang Cocok</h3>
            <p class="text-xs text-slate-500 mb-6">
                Tidak ditemukan peluang magang yang sesuai dengan kata kunci pencarian atau kombinasi filter saat ini.
            </p>
            <button wire:click="resetFilters" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg transition">
                Reset Semua Filter
            </button>
        </div>
    @endif
</div>
