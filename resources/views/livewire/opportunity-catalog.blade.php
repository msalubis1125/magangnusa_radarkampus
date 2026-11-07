<div>
    <!-- 1. SEARCH & MULTI-FILTER BAR (CANVA PAGE 2 STYLE) -->
    <div class="bg-white p-5 sm:p-7 rounded-3xl border border-slate-200/90 shadow-2xs mb-6 space-y-4">
        
        <!-- Baris 1: Search Input dengan Inline Tombol "Cari" -->
        <div class="relative flex items-center">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input 
                wire:model.live.debounce.300ms="search" 
                type="text" 
                placeholder="Cari posisi, perusahaan, atau kota" 
                class="w-full pl-11 pr-24 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0066CC] focus:border-[#0066CC] transition shadow-2xs">
            
            <button 
                type="button" 
                class="absolute right-2 px-5 py-2 rounded-xl bg-[#0066CC] hover:bg-blue-700 text-white font-bold text-xs transition shadow-2xs">
                Cari
            </button>
        </div>

        <!-- Baris 2: 4 Filter Dropdown Pills (Mode Kerja, Jurusan, Status Kemitraan, Status Lowongan) & Toggle Tampilan -->
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-12 gap-3 items-center pt-1">
            
            <!-- 1. Filter Mode Kerja -->
            <div class="lg:col-span-3">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <select wire:model.live="workMode" 
                        class="w-full pl-9 pr-8 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-[#0066CC] transition shadow-2xs appearance-none">
                        <option value="all">Mode Kerja: Semua</option>
                        <option value="hybrid">Mode: Hybrid</option>
                        <option value="wfo">Mode: WFO (Kantor)</option>
                        <option value="wfh">Mode: WFH (Remote)</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            <!-- 2. Filter Jurusan -->
            <div class="lg:col-span-3">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4 text-slate-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L1 7l11 5 9-4.09V17h2V7L12 2zm0 13c-2.67 0-8 1.34-8 4v3h16v-3c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    </div>
                    <select wire:model.live="programId" 
                        class="w-full pl-9 pr-8 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-[#0066CC] transition shadow-2xs appearance-none">
                        <option value="">Jurusan: Semua (Nasional)</option>
                        @foreach ($programs as $prog)
                            <option value="{{ $prog->id }}">Jurusan: {{ str_replace(' [DATA SIMULASI]', '', $prog->name) }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            <!-- 3. Filter Status Kemitraan -->
            <div class="lg:col-span-3">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                    <select wire:model.live="partnershipStatus" 
                        class="w-full pl-9 pr-8 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-[#0066CC] transition shadow-2xs appearance-none">
                        <option value="all">Kemitraan: Semua</option>
                        <option value="terverifikasi">Mitra Terverifikasi Kampus</option>
                        <option value="belum_diketahui">Belum Diketahui / Mandiri</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            <!-- 4. Switcher Mode Tampilan (Canva: [Daftar] | [Peta]) -->
            <div class="lg:col-span-3 flex justify-end">
                <div class="inline-flex p-1 rounded-2xl bg-slate-100 border border-slate-200/80 shadow-2xs">
                    <button wire:click="setViewMode('grid')" type="button"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-extrabold transition-all flex items-center gap-1.5 {{ $viewMode === 'grid' ? 'bg-[#0066CC] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                        </svg>
                        <span>Daftar</span>
                    </button>
                    <button wire:click="setViewMode('map')" type="button"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-extrabold transition-all flex items-center gap-1.5 {{ $viewMode === 'map' ? 'bg-[#0066CC] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                        <span>Peta</span>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- 2. SPLIT LAYOUT (CANVA PAGE 2: SISI KIRI DAFTAR KARTU + SISI KANAN PETA GIS) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- KOLOM KIRI: DAFTAR KARTU LOWONGAN (Canva Card Style) -->
        <div class="{{ $viewMode === 'map' ? 'hidden lg:block lg:col-span-7' : 'col-span-12 lg:col-span-7' }} space-y-4">
            
            <!-- Meta Baris: Total Peluang Ditemukan & Urutkan -->
            <div class="flex items-center justify-between text-xs text-slate-600 px-1">
                <span class="font-bold text-slate-800">
                    <strong>{{ $opportunities->total() }}</strong> peluang ditemukan
                </span>
                <div class="flex items-center gap-1.5 text-2xs text-slate-500">
                    <span>Urutkan:</span>
                    <span class="font-bold text-slate-700">Terbaru ▾</span>
                </div>
            </div>

            <!-- List Kartu Lowongan Vertikal (Canva Page 2) -->
            @forelse ($opportunities as $opp)
                <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-blue-300 transition-all duration-200 flex flex-col justify-between space-y-3">
                    
                    <!-- Top Row: Avatar Inisial, Info Perusahaan, Badges & Bookmark -->
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <!-- Avatar Kotak Inisial (Canva Style) -->
                            <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#0066CC] font-black text-xs flex items-center justify-center shrink-0 border border-blue-100 shadow-2xs">
                                {{ strtoupper(substr($opp->company->name, 0, 2)) }}
                            </div>
                            
                            <div class="min-w-0 space-y-0.5">
                                <h4 class="font-bold text-xs text-slate-500 truncate" title="{{ $opp->company->name }}">
                                    {{ $opp->company->name }}
                                </h4>
                                <h3 class="font-bold text-sm sm:text-base text-[#0A2540] leading-snug line-clamp-1 hover:text-[#0066CC] transition">
                                    <a href="{{ route('peluang.show', $opp->id) }}">
                                        {{ $opp->title }}
                                    </a>
                                </h3>
                            </div>
                        </div>

                        <!-- Bookmark Button -->
                        <button type="button" class="text-slate-400 hover:text-[#0066CC] p-1 shrink-0" title="Simpan Peluang">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Badges Row (Canva: Status Kemitraan + Status Aktif Deadline) -->
                    <div class="flex flex-wrap items-center gap-2 pt-0.5">
                        @if ($opp->company->partnership_status === 'terverifikasi')
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-3xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                                <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                <span>Mitra Terverifikasi Kampus</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-3xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                <span>Belum Diketahui / Mandiri</span>
                            </span>
                        @endif

                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-3xs font-bold bg-emerald-50/80 text-emerald-800 border border-emerald-100">
                            <span>Aktif s.d {{ $opp->application_deadline ? $opp->application_deadline->format('d M Y') : 'Terbuka' }}</span>
                        </span>
                    </div>

                    <!-- Details Row: Lokasi, Kuota, Mode Kerja -->
                    <div class="flex flex-wrap items-center gap-3 text-3xs text-slate-600 font-medium pt-1">
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span>{{ $opp->location }}</span>
                        </span>

                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span>{{ $opp->quota }} posisi</span>
                        </span>

                        @if ($opp->work_mode === 'wfo')
                            <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 px-2 py-0.5 rounded text-4xs font-bold border border-blue-200/60">
                                <span>WFO</span>
                            </span>
                        @elseif ($opp->work_mode === 'hybrid')
                            <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-800 px-2 py-0.5 rounded text-4xs font-bold border border-amber-200/60">
                                <span>Hybrid</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded text-4xs font-bold border border-emerald-200/60">
                                <span>WFH</span>
                            </span>
                        @endif
                    </div>

                    <!-- Majors Tags (Canva: Sistem Informasi, Desain Komunikasi Visual) -->
                    <div class="pt-1 text-3xs font-medium text-[#0066CC]">
                        @if ($opp->is_all_majors)
                            <span class="text-emerald-700 font-bold">Terbuka Semua Jurusan (Nasional)</span>
                        @else
                            @php
                                $cardJurusans = $opp->programs->map(fn($p) => preg_replace('/\s*\[.*?\]/', '', $p->name))->unique();
                            @endphp
                            <span>{{ $cardJurusans->implode(', ') ?: 'Semua Jurusan Komputasi' }}</span>
                        @endif
                    </div>

                </div>
            @empty
                <div class="bg-white rounded-2xl p-8 border border-slate-200 text-center space-y-3">
                    <p class="text-sm font-bold text-slate-800">Tidak ada lowongan yang sesuai</p>
                    <p class="text-xs text-slate-500">Coba ubah kata kunci atau setel ulang filter pencarian Anda.</p>
                </div>
            @endforelse

            <!-- Helper Card Bawah (Canva Page 2: "Belum menemukan yang cocok?") -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#0066CC] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs sm:text-sm font-bold text-[#0A2540]">Belum menemukan yang cocok?</h4>
                        <p class="text-3xs sm:text-2xs text-slate-500">Coba ubah kata kunci atau filter pencarianmu.</p>
                    </div>
                </div>

                <button wire:click="resetFilters" type="button" 
                    class="px-4 py-2 rounded-xl bg-white hover:bg-slate-50 text-[#0066CC] font-bold text-xs border border-[#0066CC] shadow-2xs transition whitespace-nowrap">
                    Atur Ulang Filter
                </button>
            </div>

            <!-- Pagination Links -->
            <div class="pt-2">
                {{ $opportunities->links() }}
            </div>

        </div>

        <!-- KOLOM KANAN: PETA GIS LEAFLET INTERAKTIF (Canva Page 2) -->
        <div class="{{ $viewMode === 'grid' ? 'hidden lg:block lg:col-span-5' : 'col-span-12 lg:col-span-5' }} space-y-3 sticky top-20">
            
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <!-- Header Peta GIS -->
                <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <h3 class="text-xs font-bold text-[#0A2540]">Peta Sebaran Geospasial Magang Nasional</h3>
                    </div>
                    <span class="text-3xs font-mono font-bold text-slate-500">{{ count($mapData) }} Titik</span>
                </div>

                <!-- Wadah Leaflet Map -->
                <div class="relative bg-slate-100"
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

                                this.map = L.map(mapEl, {
                                    center: [-6.9175, 107.6191], // Pusat Jawa / Bandung-Jakarta
                                    zoom: 7,
                                    scrollWheelZoom: false,
                                });

                                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    attribution: '&copy; OpenStreetMap contributors',
                                    maxZoom: 19
                                }).addTo(this.map);

                                const bounds = [];
                                this.mapItems.forEach(item => {
                                    if (!item.lat || !item.lng) return;

                                    const pinColor = item.work_mode === 'wfo' ? '#0066CC' : (item.work_mode === 'wfh' ? '#02A4A8' : '#FABF01');
                                    const customIcon = L.divIcon({
                                        className: 'custom-pin',
                                        html: `<div style='background-color: ${pinColor}; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; border: 2.5px solid white; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.25); font-weight: bold; font-size: 11px;'>📍</div>`,
                                        iconSize: [28, 28],
                                        iconAnchor: [14, 28],
                                        popupAnchor: [0, -28]
                                    });

                                    const marker = L.marker([item.lat, item.lng], { icon: customIcon }).addTo(this.map);
                                    bounds.push([item.lat, item.lng]);

                                    const popupContent = `
                                        <div style='font-family: inherit; font-size: 11px; line-height: 1.4; min-width: 200px; padding: 2px;'>
                                            <h4 style='font-size: 12px; font-weight: 800; color: #0A2540; margin: 0 0 2px 0;'>${item.title}</h4>
                                            <p style='font-size: 10px; font-weight: 600; color: #0066CC; margin: 0;'>${item.company_name}</p>
                                            <p style='font-size: 9px; color: #64748B; margin: 2px 0 6px 0;'>📍 ${item.location} • Kuota: <strong>${item.quota} Mhs</strong></p>
                                            <a href='${item.url}' style='display: block; text-align: center; background: #0066CC; color: white; font-weight: 700; font-size: 10px; padding: 5px 10px; border-radius: 6px; text-decoration: none;'>
                                                Buka Lowongan &rarr;
                                            </a>
                                        </div>
                                    `;
                                    marker.bindPopup(popupContent);
                                });

                                if (bounds.length > 0) {
                                    this.map.fitBounds(bounds, { padding: [40, 40], maxZoom: 11 });
                                }
                            });
                        }
                    }"
                    x-init="initMap()"
                    wire:ignore>
                    <div id="gis-catalog-leaflet-map" style="height: 480px; width: 100%; z-index: 1;"></div>
                </div>

                <!-- Bottom Map Info Pill (Canva Page 2) -->
                <div class="p-3.5 bg-emerald-50/80 border-t border-emerald-100 flex items-center gap-3 text-3xs text-emerald-900">
                    <div class="w-7 h-7 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold">Geser peta untuk jelajahi peluang di daerah lainnya</p>
                        <p class="text-emerald-700">Klik marker untuk melihat detail peluang magang.</p>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>