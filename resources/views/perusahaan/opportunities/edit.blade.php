<x-app-layout title="Edit Peluang Magang — MAGANGNUSA">
    <div class="py-8 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-xs text-slate-500 mb-6 gap-2 items-center" aria-label="Breadcrumb">
            <a href="{{ route('perusahaan.dashboard') }}" class="hover:text-brand-corporate-700 font-medium">Dashboard Perusahaan</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-800 font-bold">Edit Lowongan</span>
        </nav>

        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs">
            
            <!-- Peringatan Aturan Verifikasi -->
            <div class="p-4 mb-6 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-900 flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    <strong class="block mb-0.5">Aturan Tata Kelola MVP:</strong>
                    Sesuai spesifikasi, memperbarui data lowongan yang telah disetujui akan mengalihkan status verifikasi prodi kembali ke status <strong>Menunggu Verifikasi</strong> agar admin kampus dapat memeriksa kembali perubahan yang dilakukan.
                </div>
            </div>

            <div class="mb-8">
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Perbarui Informasi Lowongan</h1>
                <p class="text-xs text-slate-500 mt-1">{{ $opportunity->title }}</p>
            </div>

            <form action="{{ route('perusahaan.peluang.update', $opportunity->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Judul & Status Keaktifan -->
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                    <div class="sm:col-span-8">
                        <label for="title" class="block text-xs font-bold text-slate-700 mb-1">Judul Posisi Magang <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title', $opportunity->title) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div class="sm:col-span-4">
                        <label for="status" class="block text-xs font-bold text-slate-700 mb-1">Status Publikasi Lowongan <span class="text-rose-500">*</span></label>
                        <select name="status" id="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="aktif" {{ old('status', $opportunity->status) === 'aktif' ? 'selected' : '' }}>Aktif (Terbuka)</option>
                            <option value="ditutup" {{ old('status', $opportunity->status) === 'ditutup' ? 'selected' : '' }}>Ditutup (Pendaftaran Berakhir)</option>
                        </select>
                    </div>
                </div>

                <!-- Mode Kerja, Lokasi, Kuota, Tenggat -->
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label for="work_mode" class="block text-xs font-bold text-slate-700 mb-1">Mode Kerja <span class="text-rose-500">*</span></label>
                        <select name="work_mode" id="work_mode" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="hybrid" {{ old('work_mode', $opportunity->work_mode) === 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                            <option value="wfo" {{ old('work_mode', $opportunity->work_mode) === 'wfo' ? 'selected' : '' }}>WFO</option>
                            <option value="wfh" {{ old('work_mode', $opportunity->work_mode) === 'wfh' ? 'selected' : '' }}>WFH</option>
                        </select>
                    </div>

                    <div>
                        <label for="location" class="block text-xs font-bold text-slate-700 mb-1">Lokasi <span class="text-rose-500">*</span></label>
                        <input type="text" name="location" id="location" value="{{ old('location', $opportunity->location) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="quota" class="block text-xs font-bold text-slate-700 mb-1">Kuota <span class="text-rose-500">*</span></label>
                        <input type="number" name="quota" id="quota" min="1" max="50" value="{{ old('quota', $opportunity->quota) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="application_deadline" class="block text-xs font-bold text-slate-700 mb-1">Batas Waktu <span class="text-rose-500">*</span></label>
                        <input type="date" name="application_deadline" id="application_deadline" value="{{ old('application_deadline', $opportunity->application_deadline->toDateString()) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <!-- Koordinat Pemetaan GIS Leaflet -->
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-800">Koordinat Pemetaan GIS (Leaflet Map)</span>
                        <span class="text-3xs text-slate-400 font-mono">Opsional untuk Pin Interaktif</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="latitude" class="block text-2xs font-semibold text-slate-600 mb-0.5">Latitude (Lintang)</label>
                            <input type="number" step="any" name="latitude" id="latitude" value="{{ old('latitude', $opportunity->latitude) }}"
                                placeholder="Contoh: -6.890479 (Bandung)"
                                class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="longitude" class="block text-2xs font-semibold text-slate-600 mb-0.5">Longitude (Bujur)</label>
                            <input type="number" step="any" name="longitude" id="longitude" value="{{ old('longitude', $opportunity->longitude) }}"
                                placeholder="Contoh: 107.610332 (Bandung)"
                                class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>

                <!-- Deskripsi Posisi -->
                <div>
                    <label for="description" class="block text-xs font-bold text-slate-700 mb-1">Deskripsi & Ruang Lingkup Proyek <span class="text-rose-500">*</span></label>
                    <textarea name="description" id="description" rows="4" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $opportunity->description) }}</textarea>
                </div>

                <!-- Tautan Resmi & Bukti Surat -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="official_application_url" class="block text-xs font-bold text-slate-700 mb-1">Tautan Pendaftaran Resmi <span class="text-rose-500">*</span></label>
                        <input type="url" name="official_application_url" id="official_application_url" value="{{ old('official_application_url', $opportunity->official_application_url) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="source_note" class="block text-xs font-bold text-slate-700 mb-1">Nomor Surat / Bukti Kerja Sama</label>
                        <input type="text" name="source_note" id="source_note" value="{{ old('source_note', $opportunity->source_note) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <!-- Target Jurusan Sasaran (Nasional) -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200" x-data="{ isAllMajors: {{ old('is_all_majors', $opportunity->is_all_majors ? 1 : 0) ? 'true' : 'false' }} }">
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-slate-900">Target Jurusan Sasaran <span class="text-rose-500">*</span></label>
                        <span class="text-3xs font-semibold px-2 py-0.5 rounded bg-indigo-100 text-indigo-800">Skala Nasional</span>
                    </div>
                    <p class="text-2xs text-slate-500 mb-3">Tentukan apakah lowongan ini terbuka untuk seluruh jurusan atau memerlukan jurusan spesifik:</p>

                    <!-- Kartu Sakelar Terbuka untuk Semua Jurusan -->
                    <div class="mb-4 p-3.5 rounded-xl border-2 transition" :class="isAllMajors ? 'bg-emerald-50 border-emerald-400' : 'bg-white border-slate-200'">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_all_majors" value="1" x-model="isAllMajors"
                                class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <div>
                                <span class="font-extrabold text-xs text-slate-900 block">✨ Terbuka untuk Semua Jurusan (Nasional)</span>
                                <span class="text-2xs text-slate-500 block">Centang jika posisi ini terbuka untuk seluruh disiplin ilmu mahasiswa tanpa memandang jurusannya.</span>
                            </div>
                        </label>
                    </div>

                    <div x-show="!isAllMajors" x-transition>
                        <p class="text-2xs font-semibold text-slate-700 mb-2">Pilih Satu atau Beberapa Jurusan Spesifik yang Dibutuhkan:</p>
                        <div class="grid sm:grid-cols-2 gap-3">
                            @php
                                $selectedPrograms = $opportunity->programs->pluck('id')->toArray();
                            @endphp
                            @foreach ($programs as $prog)
                                <label class="flex items-start gap-2.5 p-3 rounded-lg bg-white border border-slate-200 hover:border-indigo-300 cursor-pointer text-xs">
                                    <input type="checkbox" name="program_ids[]" value="{{ $prog->id }}" 
                                        {{ in_array($prog->id, old('program_ids', $selectedPrograms)) ? 'checked' : '' }}
                                        class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 mt-0.5">
                                    <div>
                                        <span class="font-bold text-slate-900 block">Jurusan {{ str_replace(' [DATA SIMULASI]', '', $prog->name) }}</span>
                                        <span class="text-3xs text-indigo-600 font-medium">Rumpun {{ $prog->faculty ?? 'Keteknikan & Komputasi' }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('perusahaan.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-bold text-xs hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-2xl bg-brand-corporate-600 hover:bg-brand-corporate-700 text-white font-extrabold text-xs shadow-md shadow-brand-corporate-600/20 transition">
                        Simpan Perubahan Lowongan &rarr;
                    </button>
                </div>

            </form>
        </div>

    </div>
</x-app-layout>
