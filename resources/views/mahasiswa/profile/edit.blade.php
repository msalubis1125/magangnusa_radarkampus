<x-app-layout title="Profil & Portofolio Mahasiswa — MAGANGNUSA">
    <div class="py-8 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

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
                    <span class="text-3xs font-extrabold uppercase tracking-wider text-brand-teal-700 bg-brand-teal-50 px-2.5 py-0.5 rounded-full border border-brand-teal-200">
                        Profil Mahasiswa
                    </span>
                    <span class="text-3xs font-mono font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                        🔒 SIAKAD Synced
                    </span>
                </div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Profil & Portofolio Mahasiswa</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Kelola kontak pribadi, CV, dan tautan portofolio karier Anda. Data akademik disinkronkan langsung dari SIAKAD kampus.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('mahasiswa.dashboard') }}" 
                    class="px-4 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-bold transition">
                    &larr; Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- SECTION 1: Data Akademik Terverifikasi (Terkunci / Read-Only) -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        @if ($profile->program?->institution?->logo_url)
                            <div class="w-6 h-6 rounded-lg bg-white p-0.5 border border-slate-200 shrink-0 inline-flex items-center justify-center overflow-hidden">
                                <img src="{{ $profile->program->institution->logo_url }}" alt="{{ $profile->program->institution->clean_name }}" class="w-full h-full object-contain">
                            </div>
                        @else
                            <span>🎓</span>
                        @endif
                        <span>Identitas Akademik Resmi (Terkunci)</span>
                    </h3>
                    <p class="text-2xs text-slate-500 mt-0.5">
                        Data ini digunakan oleh mesin <strong>Eligibility Lens</strong> untuk memvalidasi kelayakan konversi 20 SKS MBKM.
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-3xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 self-start sm:self-auto">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Terverifikasi SIAKAD (Read-Only)
                </span>
            </div>

            <!-- Grid Identitas Mahasiswa -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200">
                    <span class="text-3xs font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Nama Lengkap</span>
                    <span class="font-extrabold text-slate-900 text-xs block truncate">{{ $user->name }}</span>
                    <span class="text-4xs font-mono text-slate-500 block truncate mt-0.5">{{ $user->email }}</span>
                </div>

                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200">
                    <span class="text-3xs font-bold uppercase tracking-wider text-slate-400 block mb-0.5">NIM & Status</span>
                    <span class="font-extrabold text-slate-900 text-xs font-mono block">{{ $profile->nim }}</span>
                    <span class="inline-block text-4xs font-bold uppercase text-emerald-700 bg-emerald-100 px-1.5 py-0.5 rounded mt-0.5">
                        {{ $profile->academic_status }}
                    </span>
                </div>

                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200">
                    <span class="text-3xs font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Program Studi</span>
                    <span class="font-extrabold text-slate-900 text-xs block truncate">{{ $profile->program->name ?? 'Teknik Informatika' }}</span>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        @if ($profile->program?->institution?->logo_url)
                            <img src="{{ $profile->program->institution->logo_url }}" alt="Logo" class="w-3.5 h-3.5 object-contain">
                        @endif
                        <span class="text-4xs text-slate-600 font-semibold block truncate">{{ $profile->program->institution->name ?? 'Institut Teknologi Bandung' }}</span>
                    </div>
                </div>

                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200">
                    <span class="text-3xs font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Semester · SKS · IPK</span>
                    <div class="flex items-baseline gap-1 mt-0.5">
                        <span class="font-extrabold text-slate-900 text-sm">Sem. {{ $profile->semester }}</span>
                        <span class="text-3xs text-slate-400">·</span>
                        <span class="font-bold text-indigo-600 text-xs">{{ $profile->sks_completed }} SKS</span>
                        <span class="text-3xs text-slate-400">·</span>
                        <span class="font-bold text-emerald-600 text-xs">IPK {{ number_format($profile->gpa, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Penjelasan Kebijakan SSOT -->
            <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200 flex items-start gap-3 text-2xs text-amber-900 leading-relaxed">
                <span class="text-base shrink-0 mt-0.5">🔒</span>
                <div>
                    <strong class="font-bold block mb-0.5">Integritas Data Akademik Nasional:</strong>
                    Sesuai regulasi sistem, data identitas akademik di atas dikunci secara permanen dan disinkronkan langsung dari SIAKAD kampus. Mahasiswa tidak dapat mengubah nilai IPK, jumlah SKS, maupun NIM secara mandiri. Apabila terdapat ketidaksesuaian data transkrip, silakan hubungi Biro Akademik atau Admin Program Studi Anda.
                </div>
            </div>
        </div>

        <!-- SECTION 2: Formulir Data Portofolio & Kontak Pribadi (Boleh Diedit) -->
        <form method="POST" action="{{ route('mahasiswa.profil.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <span>💼</span>
                        <span>Data Kontak & Portofolio Pelamar</span>
                    </h3>
                    <p class="text-2xs text-slate-500 mt-0.5">
                        Informasi ini akan diteruskan ke HR instansi mitra saat Anda mengajukan lamaran magang.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Nomor WhatsApp / Telepon Aktif <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" required
                            placeholder="0812-3456-7890"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                    </div>

                    <div>
                        <label for="domicile_city" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Kota Domisili Saat Ini
                        </label>
                        <input type="text" name="domicile_city" id="domicile_city" value="{{ old('domicile_city', $profile->domicile_city) }}"
                            placeholder="Contoh: Bandung, Jakarta Selatan, Sleman"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <span class="text-4xs text-slate-400 mt-0.5 block">Membantu pencocokan radius jarak kantor pada peta Leaflet GIS.</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="cv_url" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Tautan Berkas CV / Resume (URL)
                        </label>
                        <input type="url" name="cv_url" id="cv_url" value="{{ old('cv_url', $profile->cv_url) }}"
                            placeholder="https://drive.google.com/file/d/.../view"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                        <span class="text-4xs text-slate-400 mt-0.5 block">Pastikan akses tautan Google Drive / Dropbox disetel ke publik ("Siapa saja yang memiliki tautan").</span>
                    </div>

                    <div>
                        <label for="linkedin_url" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Tautan Profil LinkedIn
                        </label>
                        <input type="url" name="linkedin_url" id="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url) }}"
                            placeholder="https://linkedin.com/in/username"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="portfolio_url" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Tautan GitHub / Website Portofolio / Behance
                        </label>
                        <input type="url" name="portfolio_url" id="portfolio_url" value="{{ old('portfolio_url', $profile->portfolio_url) }}"
                            placeholder="https://github.com/username atau https://portofolio.me"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                    </div>

                    <div>
                        <label for="career_interest" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                            Minat Bidang Karier / Role Impian
                        </label>
                        <input type="text" name="career_interest" id="career_interest" value="{{ old('career_interest', $profile->career_interest) }}"
                            placeholder="Contoh: Backend Engineer, UI/UX Designer, Data Analyst"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-2xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Ringkasan Bio / Fokus Peminatan
                    </label>
                    <textarea name="notes" id="notes" rows="3"
                        placeholder="Deskripsikan secara singkat keahlian teknis utama, pengalaman proyek kuliah, atau motivasi magang Anda..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">{{ old('notes', $profile->notes) }}</textarea>
                </div>
            </div>

            <!-- Submit Button Bar -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex items-center justify-between">
                <p class="text-2xs text-slate-400 font-mono">
                    Perubahan data kontak & portofolio akan tersimpan secara otomatis.
                </p>
                <button type="submit" 
                    class="px-6 py-3 rounded-2xl bg-brand-teal-600 hover:bg-brand-teal-700 text-white font-extrabold text-xs shadow-md shadow-brand-teal-600/20 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Simpan Portofolio & Kontak</span>
                </button>
            </div>
        </form>

    </div>
</x-app-layout>
