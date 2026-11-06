<div>
    <!-- Panel Filter dan Pencarian Interaktif (Dribbble Glassmorphism Style) -->
    <div class="backdrop-blur-md bg-white/95 p-5 sm:p-7 rounded-3xl border border-slate-200/80 shadow-md mb-8 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-center">
            
            <!-- Input Pencarian -->
            <div class="md:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input 
                    wire:model.live.debounce.300ms="search" 
                    type="text" 
                    placeholder="Cari posisi magang, teknologi, atau nama perusahaan..." 
                    class="w-full pl-10 pr-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all shadow-2xs">
            </div>

            <!-- Filter Mode Kerja -->
            <div class="md:col-span-3">
                <select wire:model.live="workMode" 
                    class="w-full py-2.5 px-3 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white text-xs font-medium text-slate-700 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition shadow-2xs">
                    <option value="all">Semua Mode Kerja</option>
                    <option value="hybrid">🏢 Hybrid (Kombinasi)</option>
                    <option value="wfo">💼 WFO (Kerja di Kantor)</option>
                    <option value="wfh">🌐 WFH (Remote / Jarak Jauh)</option>
                </select>
            </div>

            <!-- Filter Jurusan Sasaran -->
            <div class="md:col-span-3">
                <select wire:model.live="programId" 
                    class="w-full py-2.5 px-3 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white text-xs font-medium text-slate-700 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition shadow-2xs">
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
                    class="w-full py-2.5 px-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center justify-center gap-1 whitespace-nowrap shadow-2xs">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>Reset</span>
                </button>
            </div>

        </div>

        <!-- Filter Cepat Status Kerja Sama & Segmented Switcher Mode Tampilan -->
        <div class="pt-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="text-3xs font-bold uppercase tracking-wider text-slate-400 mr-1">Status Kemitraan:</span>
                <button wire:click="$set('partnershipStatus', 'all')" 
                    class="px-3 py-1 rounded-full text-3xs font-bold transition-all {{ $partnershipStatus === 'all' ? 'bg-slate-900 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua
                </button>
                <button wire:click="$set('partnershipStatus', 'terverifikasi')" 
                    class="px-3 py-1 rounded-full text-3xs font-bold transition-all flex items-center gap-1 {{ $partnershipStatus === 'terverifikasi' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $partnershipStatus === 'terverifikasi' ? 'bg-white' : 'bg-emerald-500' }}"></span>
                    Terverifikasi
                </button>
                <button wire:click="$set('partnershipStatus', 'belum_diketahui')" 
                    class="px-3 py-1 rounded-full text-3xs font-bold transition-all flex items-center gap-1 {{ $partnershipStatus === 'belum_diketahui' ? 'bg-amber-600 text-white shadow-xs' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $partnershipStatus === 'belum_diketahui' ? 'bg-white' : 'bg-amber-500' }}"></span>
                    Belum Diketahui
                </button>
            </div>

            <!-- Segmented Switcher Tampilan (Dribbble Pill Style) -->
            <div class="flex items-center gap-2">
                <div class="inline-flex p-1 rounded-2xl bg-slate-100 border border-slate-200/80 shadow-2xs">
                    <button wire:click="setViewMode('grid')" type="button"
                        class="px-3 py-1.5 rounded-xl text-xs font-extrabold transition-all flex items-center gap-1.5 {{ $viewMode === 'grid' ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        <span>Daftar Kartu</span>
                    </button>
                    <button wire:click="setViewMode('map')" type="button"
                        class="px-3 py-1.5 rounded-xl text-xs font-extrabold transition-all flex items-center gap-1.5 {{ $viewMode === 'map' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                        <span>Peta GIS Interaktif</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- TAMPILAN 1: PETA GIS LEAFLET INTERAKTIF -->
    @if ($viewMode === 'map')
        <div class="space-y-4 mb-8">
            <!-- Bar Legenda & Statistik Peta GIS -->
            <div class="backdrop-blur-md bg-white/95 p-4 rounded-3xl border border-slate-200/80 shadow-xs flex flex-wrap items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="font-extrabold text-slate-900">Peta Sebaran Geospasial Magang Nasional</span>
                    <span class="text-slate-300">|</span>
                    <span class="text-slate-500 font-mono text-2xs"><strong>{{ count($mapData) }}</strong> Titik Mitra Terverifikasi</span>
                </div>

                <div class="flex flex-wrap items-center gap-2 text-3xs font-bold">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                        <span class="w-2 h-2 rounded-full bg-blue-600"></span> WFO (On-Site)
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span> Hybrid
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> WFH / Remote
                    </span>
                </div>
            </div>

            <!-- Wadah Peta Leaflet dengan Alpine.js -->
            <div class="relative rounded-3xl overflow-hidden border border-slate-200 shadow-md bg-slate-100"
                x-data="{
                    map: null,
                    mapItems: @js($mapData),
                    initMap() {
                        this.$nextTick(() => {
                            if (typeof L === 'undefined') {
                                console.warn('Leaflet JS belum termuat');
                                return;
                            }

                            const mapEl = document.getElementById('gis-catalog-leaflet-map');
                            if (!mapEl) return;

                            if (this.map) {
                                this.map.remove();
                            }

                            // Inisialisasi Titik Tengah Indonesia
                            this.map = L.map(mapEl, {
                                center: [-2.5, 118.0],
                                zoom: 5,
                                scrollWheelZoom: false,
                            });

                            // Tile Layer OpenStreetMap Standard
                            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                attribution: '&copy; OpenStreetMap contributors',
                                maxZoom: 19
                            }).addTo(this.map);

                            const bounds = [];
                            this.mapItems.forEach(item => {
                                if (!item.lat || !item.lng) return;

                                const pinColor = item.work_mode === 'wfo' ? '#2563eb' : (item.work_mode === 'wfh' ? '#059669' : '#d97706');
                                const customIcon = L.divIcon({
                                    className: 'custom-pin',
                                    html: `<div style='background-color: ${pinColor}; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; border: 3px solid white; box-shadow: 0 4px 8px -1px rgba(0,0,0,0.3); font-weight: bold; font-size: 12px;'>📍</div>`,
                                    iconSize: [30, 30],
                                    iconAnchor: [15, 30],
                                    popupAnchor: [0, -30]
                                });

                                const marker = L.marker([item.lat, item.lng], { icon: customIcon }).addTo(this.map);
                                bounds.push([item.lat, item.lng]);

                                const targetBadge = item.is_all_majors 
                                    ? `<span style='display:inline-block; font-size: 10px; font-weight: bold; color: #065f46; background: #d1fae5; padding: 2px 8px; border-radius: 6px; margin-bottom: 4px;'>✨ Terbuka Semua Jurusan</span>`
                                    : `<span style='display:inline-block; font-size: 10px; font-weight: bold; color: #3730a3; background: #e0e7ff; padding: 2px 8px; border-radius: 6px; margin-bottom: 4px;'>Jurusan: ${item.jurusans}</span>`;

                                const popupContent = `
                                    <div style='font-family: inherit; font-size: 12px; line-height: 1.4; min-width: 220px; max-width: 280px; padding: 2px;'>
                                        ${targetBadge}
                                        <h4 style='font-size: 13px; font-weight: 800; color: #0f172a; margin: 4px 0;'>${item.title}</h4>
                                        <p style='font-size: 11px; font-weight: 600; color: #475569; margin: 0;'>🏢 ${item.company_name}</p>
                                        <p style='font-size: 10px; color: #64748b; margin: 2px 0 8px 0;'>📍 ${item.location} · Kuota: <strong>${item.quota} Mhs</strong></p>
                                        <a href='${item.url}' style='display: block; text-align: center; background: #4f46e5; color: white; font-weight: 700; font-size: 11px; padding: 7px 12px; border-radius: 8px; text-decoration: none;'>
                                            Lihat Rincian Lowongan &rarr;
                                        </a>
                                    </div>
                                `;

                                marker.bindPopup(popupContent);
                            });

                            if (bounds.length > 0) {
                                this.map.fitBounds(bounds, { padding: [50, 50], maxZoom: 12 });
                            }
                        });
                    }
                }"
                x-init="initMap()"
                wire:ignore>
                <div id="gis-catalog-leaflet-map" style="height: 560px; width: 100%; z-index: 1;"></div>
            </div>
        </div>
    @else
        <!-- TAMPILAN 2: GRID KARTU LOWONGAN MAGANG (Dribbble Card Polish) -->
        @if ($opportunities->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($opportunities as $opp)
                    <div class="group relative bg-white rounded-3xl border border-slate-200/80 hover:border-indigo-400 hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between overflow-hidden">
                        
                        <div class="p-6 sm:p-7 space-y-4">
                            <!-- Top Bar: Avatar Logo Instansi & Status Kemitraan Kampus -->
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-indigo-50 to-slate-100 border border-slate-200/80 flex items-center justify-center font-extrabold text-sm text-indigo-700 shadow-2xs group-hover:scale-105 transition-transform">
                                        🏢
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-2xs font-bold text-slate-500 truncate" title="{{ $opp->company->name }}">
                                            {{ $opp->company->name }}
                                        </p>
                                        <p class="text-3xs text-slate-400 font-mono">
                                            {{ $opp->company->city ?? 'Indonesia' }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Status Kemitraan -->
                                @if ($opp->company->partnership_status === 'terverifikasi')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-3xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200/80 whitespace-nowrap" title="Kerja sama institusi telah diverifikasi kampus">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <span>Terverifikasi</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-3xs font-extrabold bg-amber-50 text-amber-700 border border-amber-200/80 whitespace-nowrap">
                                        <span>Mitra Baru</span>
                                    </span>
                                @endif
                            </div>

                            <!-- Judul Lowongan -->
                            <div>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-snug line-clamp-2 group-hover:text-indigo-600 transition">
                                    <a href="{{ route('peluang.show', $opp->id) }}">
                                        {{ $opp->title }}
                                    </a>
                                </h3>
                            </div>

                            <!-- Metadata Chips (Mode Kerja, Penempatan, Kuota) -->
                            <div class="flex flex-wrap gap-1.5 text-3xs font-bold">
                                @if ($opp->work_mode === 'wfo')
                                    <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 border border-blue-200/80 px-2.5 py-1 rounded-lg">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span> WFO (On-Site)
                                    </span>
                                @elseif ($opp->work_mode === 'hybrid')
                                    <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-800 border border-amber-200/80 px-2.5 py-1 rounded-lg">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Hybrid
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-200/80 px-2.5 py-1 rounded-lg">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Remote / WFH
                                    </span>
                                @endif

                                <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg">
                                    📍 {{ $opp->location }}
                                </span>

                                <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg font-mono">
                                    👥 Kuota: {{ $opp->quota }}
                                </span>
                            </div>

                            <!-- Target Kualifikasi Jurusan -->
                            <div>
                                <p class="text-4xs font-bold uppercase tracking-wider text-slate-400 mb-1">Target Kualifikasi:</p>
                                <div class="flex flex-wrap gap-1">
                                    @if ($opp->is_all_majors)
                                        <span class="text-3xs font-extrabold px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center gap-1">
                                            <span>✨</span>
                                            <span>Terbuka Semua Jurusan</span>
                                        </span>
                                    @else
                                        @php
                                            $cardJurusans = $opp->programs->map(fn($p) => preg_replace('/\s*\[.*?\]/', '', $p->name))->unique();
                                        @endphp
                                        @forelse ($cardJurusans as $jName)
                                            <span class="text-3xs font-bold px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-100">
                                                Jurusan {{ $jName }}
                                            </span>
                                        @empty
                                            <span class="text-3xs text-slate-400">Semua Jurusan</span>
                                        @endforelse
                                    @endif
                                </div>
                            </div>

                            <!-- Deskripsi Singkat -->
                            <p class="text-2xs text-slate-600 line-clamp-2 leading-relaxed">
                                {{ $opp->description }}
                            </p>
                        </div>

                        <!-- Footer Kartu: SKS MBKM, Batas Pendaftaran & CTA Button -->
                        <div class="px-6 sm:px-7 py-3.5 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between gap-3 text-xs">
                            <div>
                                <p class="text-4xs font-bold uppercase tracking-wider text-slate-400">Batas Waktu</p>
                                <p class="font-extrabold text-slate-800 font-mono text-2xs">
                                    {{ $opp->application_deadline ? $opp->application_deadline->format('d M Y') : 'Terbuka' }}
                                </p>
                            </div>

                            <a href="{{ route('peluang.show', $opp->id) }}" 
                                class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-2xs shadow-xs hover:shadow transition-all duration-200 flex items-center gap-1">
                                <span>Lihat Detail</span>
                                <span>&rarr;</span>
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>

            <!-- Pagination Bar -->
            <div class="mt-8">
                {{ $opportunities->links() }}
            </div>
        @else
            <!-- Keadaan Kosong (Dribbble Empty State) -->
            <div class="backdrop-blur-md bg-white rounded-3xl border border-slate-200/80 p-12 text-center max-w-lg mx-auto my-8 shadow-sm">
                <div class="w-16 h-16 rounded-3xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-4 border border-indigo-100 text-2xl">
                    🔍
                </div>
                <h3 class="text-base font-extrabold text-slate-900 mb-1">Tidak Ada Lowongan yang Cocok</h3>
                <p class="text-xs text-slate-500 mb-6 leading-relaxed">
                    Tidak ditemukan posisi magang yang sesuai dengan kata kunci pencarian atau kombinasi filter saat ini.
                </p>
                <button wire:click="resetFilters" 
                    class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-xs transition">
                    Reset Semua Filter
                </button>
            </div>
        @endif
    @endif
</div>
