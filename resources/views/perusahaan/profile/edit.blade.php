<x-app-layout title="Profil & Pengaturan Instansi — MAGANGNUSA">
    <div class="py-8 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Flash Message Notification -->
        @if (session('status'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-base">✅</span>
                    <span>{{ session('status') }}</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                <p class="font-bold flex items-center gap-1.5">
                    <span>⚠️</span> Terdapat kesalahan input. Silakan periksa formulir berikut:
                </p>
                <ul class="list-disc list-inside space-y-0.5 text-2xs pl-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Header Section -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-3xs font-extrabold uppercase tracking-wider text-brand-corporate-700 bg-brand-corporate-50 px-2.5 py-0.5 rounded-full border border-brand-corporate-200">
                        Pengaturan Akun Mitra
                    </span>
                    <span class="text-3xs bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold px-2.5 py-0.5 rounded-full capitalize">
                        Status: {{ $company->partnership_status ?? 'Terverifikasi' }}
                    </span>
                </div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Profil & Tata Kelola Instansi</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Kelola identitas publik perusahaan, alamat & koordinat geospasial GIS, PIC resmi, dan kebijakan operasional magang.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('perusahaan.dashboard') }}" 
                    class="px-4 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-bold transition">
                    &larr; Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- Formulir Pengaturan Instansi -->
        <form method="POST" action="{{ route('perusahaan.profil.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- SECTION 1: Identitas & Profil Publik Perusahaan -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <span>🏢</span>
                        <span>Identitas & Profil Publik Instansi</span>
                    </h3>
                    <p class="text-2xs text-slate-500 mt-0.5">Informasi ini akan ditampilkan pada beranda publik dan kartu lowongan mahasiswa.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Nama Resmi Perusahaan / Lembaga <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $company->name) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label for="industry" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Sektor Industri / Bidang <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="industry" id="industry" value="{{ old('industry', $company->industry) }}" required
                            placeholder="Contoh: Teknologi Informasi & Perangkat Lunak"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Deskripsi Profil Perusahaan
                    </label>
                    <textarea name="description" id="description" rows="3"
                        placeholder="Jelaskan secara ringkas mengenai perusahaan, lini bisnis, dan budaya kerja..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">{{ old('description', $company->description) }}</textarea>
                </div>

                <div>
                    <label for="website" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Situs Web Resmi (URL)
                    </label>
                    <input type="url" name="website" id="website" value="{{ old('website', $company->website) }}"
                        placeholder="https://perusahaan.co.id"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                </div>
            </div>

            <!-- SECTION 2: Lokasi Geospasial & Pemetaan GIS Leaflet -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                            <span>🗺️</span>
                            <span>Lokasi Kantor & Titik Geospasial (GIS Leaflet)</span>
                        </h3>
                        <p class="text-2xs text-slate-500 mt-0.5">Memastikan posisi kantor instansi terpetakan secara presisi pada peta sebaran nasional.</p>
                    </div>
                    <span class="text-3xs font-mono font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-200">
                        Leaflet OSM Active
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="city" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Kota Penempatan / Kantor Pusat
                        </label>
                        <input type="text" name="city" id="city" value="{{ old('city', $company->city) }}"
                            placeholder="Contoh: Bandung, Jakarta Selatan, Surabaya"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label for="latitude" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Latitude (Garis Lintang)
                        </label>
                        <input type="number" step="any" name="latitude" id="latitude" value="{{ old('latitude', $company->latitude) }}"
                            placeholder="-6.8904"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                    </div>

                    <div>
                        <label for="longitude" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Longitude (Garis Bujur)
                        </label>
                        <input type="number" step="any" name="longitude" id="longitude" value="{{ old('longitude', $company->longitude) }}"
                            placeholder="107.6105"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Alamat Lengkap Kantor
                    </label>
                    <textarea name="address" id="address" rows="2"
                        placeholder="Contoh: Jl. Ir. H. Juanda No. 84, Dago, Coblong, Kota Bandung, Jawa Barat 40135"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">{{ old('address', $company->address) }}</textarea>
                </div>

                <!-- Preview Mini Map Leaflet -->
                <div class="rounded-2xl overflow-hidden border border-slate-200">
                    <div id="company-profile-leaflet-map" style="height: 220px; width: 100%; z-index: 1;"></div>
                </div>
                <p class="text-3xs text-slate-400 italic">
                    💡 Tip: Anda dapat mengklik titik mana saja pada peta di atas untuk memperbarui koordinat Latitude & Longitude secara otomatis.
                </p>
            </div>

            <!-- SECTION 3: Penanggung Jawab & Kontak Resmi (PIC) -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <span>👤</span>
                        <span>Penanggung Jawab & Kontak Resmi (PIC / HR)</span>
                    </h3>
                    <p class="text-2xs text-slate-500 mt-0.5">Kontak utama untuk penerbitan surat tugas magang dan verifikasi dosen pembimbing.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="contact_person" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Nama Lengkap PIC / HR <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="contact_person" id="contact_person" value="{{ old('contact_person', $company->contact_person) }}" required
                            placeholder="Contoh: Sarah Anindya, S.Psi"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label for="contact_email" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Email Resmi Konfirmasi <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', $company->contact_email) }}" required
                            placeholder="hr@perusahaan.co.id"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                    </div>

                    <div>
                        <label for="contact_phone" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            No. WhatsApp / Telepon PIC
                        </label>
                        <input type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone', $company->contact_phone) }}"
                            placeholder="0812-3456-7890"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                    </div>
                </div>
            </div>

            <!-- SECTION 4: Kebijakan Operasional & Standar MBKM -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <span>⚙️</span>
                        <span>Kebijakan Operasional & Standar Magang MBKM</span>
                    </h3>
                    <p class="text-2xs text-slate-500 mt-0.5">Pengaturan bawaan untuk penghitungan jam kerja, pemenuhan 20 SKS, dan alur seleksi.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="default_work_mode" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Format Kerja Bawaan <span class="text-rose-500">*</span>
                        </label>
                        <select name="default_work_mode" id="default_work_mode" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none bg-white">
                            <option value="hybrid" {{ old('default_work_mode', $company->default_work_mode ?? 'hybrid') === 'hybrid' ? 'selected' : '' }}>🏢 Hybrid (Kombinasi)</option>
                            <option value="wfo" {{ old('default_work_mode', $company->default_work_mode) === 'wfo' ? 'selected' : '' }}>💼 On-Site (WFO)</option>
                            <option value="remote" {{ old('default_work_mode', $company->default_work_mode) === 'remote' ? 'selected' : '' }}>🌐 Remote (WFH)</option>
                        </select>
                    </div>

                    <div>
                        <label for="work_hours_per_week" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Jam Kerja Mingguan (Jam/Minggu) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" name="work_hours_per_week" id="work_hours_per_week" min="10" max="60" required
                            value="{{ old('work_hours_per_week', $company->work_hours_per_week ?? 40) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                        <span class="text-4xs text-slate-400 mt-0.5 block">Standar 20 SKS MBKM adalah 35 - 40 jam/minggu.</span>
                    </div>

                    <div>
                        <label for="selection_method" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Metode Seleksi Utama <span class="text-rose-500">*</span>
                        </label>
                        <select name="selection_method" id="selection_method" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none bg-white">
                            <option value="portfolio_interview" {{ old('selection_method', $company->selection_method ?? 'portfolio_interview') === 'portfolio_interview' ? 'selected' : '' }}>📄 Portofolio & Wawancara</option>
                            <option value="technical_test" {{ old('selection_method', $company->selection_method) === 'technical_test' ? 'selected' : '' }}>💻 Tes Teknis & Wawancara</option>
                            <option value="interview_only" {{ old('selection_method', $company->selection_method) === 'interview_only' ? 'selected' : '' }}>🎙️ Wawancara Langsung</option>
                            <option value="fast_track" {{ old('selection_method', $company->selection_method) === 'fast_track' ? 'selected' : '' }}>⚡ Jalur Cepat (Verifikasi Berkas)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Submit Button Bar -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex items-center justify-between">
                <p class="text-2xs text-slate-400 font-mono">
                    Perubahan data instansi akan tercatat secara otomatis pada log audit sistem.
                </p>
                <button type="submit" 
                    class="px-6 py-3 rounded-2xl bg-brand-corporate-600 hover:bg-brand-corporate-700 text-white font-extrabold text-xs shadow-md shadow-brand-corporate-600/20 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Simpan Profil & Pengaturan</span>
                </button>
            </div>
        </form>

    </div>

    <!-- Script Leaflet Interactive Coordinate Picker -->
    <script>
        (function() {
            function initCompanyProfileMap() {
                if (typeof L === 'undefined') {
                    setTimeout(initCompanyProfileMap, 100);
                    return;
                }
                const mapEl = document.getElementById('company-profile-leaflet-map');
                if (!mapEl) return;

                const latInput = document.getElementById('latitude');
                const lngInput = document.getElementById('longitude');

                let initialLat = parseFloat(latInput.value) || -6.9025;
                let initialLng = parseFloat(lngInput.value) || 107.6186;

                const map = L.map(mapEl, {
                    center: [initialLat, initialLng],
                    zoom: 13,
                    scrollWheelZoom: false,
                });

                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(map);

                const customIcon = L.divIcon({
                    className: 'custom-pin-company',
                    html: '<div style="background-color: #0c5fa5; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; border: 3px solid white; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.3); font-weight: bold; font-size: 14px;">🏢</div>',
                    iconSize: [32, 32],
                    iconAnchor: [16, 32]
                });

                let marker = L.marker([initialLat, initialLng], { icon: customIcon, draggable: true }).addTo(map);

                function updateInputs(lat, lng) {
                    latInput.value = lat.toFixed(6);
                    lngInput.value = lng.toFixed(6);
                }

                marker.on('dragend', function(e) {
                    const position = marker.getLatLng();
                    updateInputs(position.lat, position.lng);
                });

                map.on('click', function(e) {
                    marker.setLatLng(e.latlng);
                    updateInputs(e.latlng.lat, e.latlng.lng);
                });

                latInput.addEventListener('change', function() {
                    const lat = parseFloat(latInput.value);
                    const lng = parseFloat(lngInput.value);
                    if (!isNaN(lat) && !isNaN(lng)) {
                        marker.setLatLng([lat, lng]);
                        map.panTo([lat, lng]);
                    }
                });

                lngInput.addEventListener('change', function() {
                    const lat = parseFloat(latInput.value);
                    const lng = parseFloat(lngInput.value);
                    if (!isNaN(lat) && !isNaN(lng)) {
                        marker.setLatLng([lat, lng]);
                        map.panTo([lat, lng]);
                    }
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initCompanyProfileMap);
            } else {
                initCompanyProfileMap();
            }
        })();
    </script>
</x-app-layout>
