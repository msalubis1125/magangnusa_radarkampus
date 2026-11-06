<x-app-layout title="Tambah Peluang Magang — MAGANGNUSA">
    <div class="py-8 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-xs text-slate-500 mb-6 gap-2 items-center" aria-label="Breadcrumb">
            <a href="{{ route('perusahaan.dashboard') }}" class="hover:text-brand-corporate-700 font-medium">Dashboard Perusahaan</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-800 font-bold">Buat Lowongan Baru</span>
        </nav>

        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs">
            <div class="mb-8">
                <span class="inline-block text-3xs font-extrabold uppercase tracking-wider text-brand-corporate-700 bg-brand-corporate-50 px-2.5 py-0.5 rounded-full border border-brand-corporate-200 mb-1">
                    Mitra Industri: {{ $company->name }}
                </span>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Terbitkan Peluang Magang Baru</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Lengkapi informasi posisi magang, persyaratan kualifikasi industri, dan kanal lamaran resmi.
                </p>
            </div>

            <form action="{{ route('perusahaan.peluang.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- 1. Judul & Mode Kerja -->
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                    <div class="sm:col-span-8">
                        <label for="title" class="block text-xs font-bold text-slate-700 mb-1">Judul Posisi Magang <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required
                            placeholder="Contoh: Junior Backend Developer Intern (PHP & Laravel)"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div class="sm:col-span-4">
                        <label for="work_mode" class="block text-xs font-bold text-slate-700 mb-1">Mode Kerja <span class="text-rose-500">*</span></label>
                        <select name="work_mode" id="work_mode" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="hybrid" {{ old('work_mode') === 'hybrid' ? 'selected' : '' }}>Hybrid (Kombinasi)</option>
                            <option value="wfo" {{ old('work_mode') === 'wfo' ? 'selected' : '' }}>WFO (Kerja di Kantor)</option>
                            <option value="wfh" {{ old('work_mode') === 'wfh' ? 'selected' : '' }}>WFH (Remote)</option>
                        </select>
                    </div>
                </div>

                <!-- 2. Lokasi, Kuota, Tenggat -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="location" class="block text-xs font-bold text-slate-700 mb-1">Lokasi Kerja <span class="text-rose-500">*</span></label>
                        <input type="text" name="location" id="location" value="{{ old('location', 'Pekanbaru') }}" required
                            placeholder="Contoh: Pekanbaru / Remote"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="quota" class="block text-xs font-bold text-slate-700 mb-1">Kuota Mahasiswa <span class="text-rose-500">*</span></label>
                        <input type="number" name="quota" id="quota" min="1" max="50" value="{{ old('quota', 2) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="application_deadline" class="block text-xs font-bold text-slate-700 mb-1">Batas Waktu Lamaran <span class="text-rose-500">*</span></label>
                        <input type="date" name="application_deadline" id="application_deadline" value="{{ old('application_deadline', now()->addDays(30)->toDateString()) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <!-- 2b. Koordinat Pemetaan GIS Leaflet -->
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-800">Koordinat Pemetaan GIS (Leaflet Map)</span>
                        <span class="text-3xs text-slate-400 font-mono">Opsional untuk Pin Interaktif</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="latitude" class="block text-2xs font-semibold text-slate-600 mb-0.5">Latitude (Lintang)</label>
                            <input type="number" step="any" name="latitude" id="latitude" value="{{ old('latitude') }}"
                                placeholder="Contoh: -6.890479 (Bandung) atau -6.225580 (Jakarta)"
                                class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="longitude" class="block text-2xs font-semibold text-slate-600 mb-0.5">Longitude (Bujur)</label>
                            <input type="number" step="any" name="longitude" id="longitude" value="{{ old('longitude') }}"
                                placeholder="Contoh: 107.610332 (Bandung) atau 106.809750 (Jakarta)"
                                class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>

                <!-- 3. Deskripsi Posisi -->
                <div>
                    <label for="description" class="block text-xs font-bold text-slate-700 mb-1">Deskripsi & Ruang Lingkup Proyek <span class="text-rose-500">*</span></label>
                    <textarea name="description" id="description" rows="4" required
                        placeholder="Jelaskan peran magang, kegiatan harian, bimbingan teknis yang diberikan, dan ekspektasi hasil pembelajaran..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>
                </div>

                <!-- 4. Kanal Resmi Pendaftaran & Kontak -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="official_application_url" class="block text-xs font-bold text-slate-700 mb-1">Tautan Pendaftaran Resmi (Eksternal) <span class="text-rose-500">*</span></label>
                        <input type="url" name="official_application_url" id="official_application_url" value="{{ old('official_application_url') }}" required
                            placeholder="https://karir.perusahaan.com/internships"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <span class="text-2xs text-slate-400 mt-0.5 block">MAGANGNUSA tidak memproses berkas; mahasiswa mendaftar langsung lewat tautan ini.</span>
                    </div>

                    <div>
                        <label for="contact_email" class="block text-xs font-bold text-slate-700 mb-1">Email Kontak Penanggung Jawab</label>
                        <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', $company->contact_email) }}"
                            placeholder="hr@perusahaan.com"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <!-- 5. Bukti / Nomor Surat Kerja Sama -->
                <div>
                    <label for="source_note" class="block text-xs font-bold text-slate-700 mb-1">Nomor Surat / Bukti Kerja Sama</label>
                    <input type="text" name="source_note" id="source_note" value="{{ old('source_note') }}"
                        placeholder="Contoh: MoU Kemitraan Kampus No. 042/MoU/2026 atau Pengumuman Resmi Batch 2"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <span class="text-2xs text-slate-400 mt-0.5 block">Diperlukan oleh Admin Prodi untuk memverifikasi keabsahan peluang sebelum disahkan.</span>
                </div>

                <!-- 6. Pilihan Target Jurusan Sasaran (Nasional) -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200" x-data="{ isAllMajors: {{ old('is_all_majors', 0) ? 'true' : 'false' }} }">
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
                                <span class="text-2xs text-slate-500 block">Centang jika posisi ini terbuka untuk semua latar belakang disiplin ilmu mahasiswa di seluruh Indonesia.</span>
                            </div>
                        </label>
                    </div>
                    
                    <div x-show="!isAllMajors" x-transition>
                        <p class="text-2xs font-semibold text-slate-700 mb-2">Pilih Satu atau Beberapa Jurusan Spesifik yang Dibutuhkan:</p>
                        <div class="grid sm:grid-cols-2 gap-3">
                            @foreach ($programs as $prog)
                                <label class="flex items-start gap-2.5 p-3 rounded-lg bg-white border border-slate-200 hover:border-indigo-300 cursor-pointer text-xs">
                                    <input type="checkbox" name="program_ids[]" value="{{ $prog->id }}" 
                                        {{ in_array($prog->id, old('program_ids', [1])) ? 'checked' : '' }}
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

                <!-- 7. Persyaratan Kualifikasi Perusahaan (Employer Requirements) -->
                <div class="p-4 bg-purple-50/50 rounded-xl border border-purple-200 space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-purple-900">Persyaratan Kualifikasi Perusahaan</label>
                        <span class="text-2xs font-semibold px-2 py-0.5 rounded bg-purple-100 text-purple-800">Syarat Industri</span>
                    </div>
                    <p class="text-2xs text-slate-600">Keterampilan teknis yang diharapkan perusahaan dari pelamar:</p>

                    <div class="space-y-3">
                        <div class="p-3 bg-white rounded-lg border border-purple-100 grid sm:grid-cols-12 gap-3 items-center">
                            <div class="sm:col-span-8">
                                <input type="text" name="requirements[0][title]" value="Pemahaman Dasar Pemrograman & Basis Data" placeholder="Nama Kualifikasi (misal: Dasar OOP & SQL)" class="w-full text-xs p-2 rounded border border-slate-300">
                            </div>
                            <div class="sm:col-span-4 flex items-center gap-2">
                                <select name="requirements[0][is_mandatory]" class="text-xs p-2 rounded border border-slate-300 w-full">
                                    <option value="1">Wajib</option>
                                    <option value="0">Nilai Plus</option>
                                </select>
                            </div>
                        </div>

                        <div class="p-3 bg-white rounded-lg border border-purple-100 grid sm:grid-cols-12 gap-3 items-center">
                            <div class="sm:col-span-8">
                                <input type="text" name="requirements[1][title]" value="Kemampuan Kolaborasi Tim & Disiplin" placeholder="Nama Kualifikasi" class="w-full text-xs p-2 rounded border border-slate-300">
                            </div>
                            <div class="sm:col-span-4 flex items-center gap-2">
                                <select name="requirements[1][is_mandatory]" class="text-xs p-2 rounded border border-slate-300 w-full">
                                    <option value="1">Wajib</option>
                                    <option value="0">Nilai Plus</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('perusahaan.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-bold text-xs hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-2xl bg-brand-corporate-600 hover:bg-brand-corporate-700 text-white font-extrabold text-xs shadow-md shadow-brand-corporate-600/20 transition">
                        Terbitkan Lowongan ke Antrean Prodi &rarr;
                    </button>
                </div>

            </form>
        </div>

    </div>
</x-app-layout>
