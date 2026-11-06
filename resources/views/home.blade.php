<x-app-layout>
    <!-- Hero Section -->
    <section class="py-16 md:py-24 bg-linear-to-b from-indigo-50/60 to-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-800 mb-6">
                <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                Inisiatif Akses Pengalaman Industri
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight max-w-4xl mx-auto">
                Cek status dan syarat magang <span class="text-indigo-600">sebelum melamar.</span>
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-slate-600 max-w-2xl mx-auto leading-relaxed">
                MAGANGNUSA membantu mahasiswa Sistem Informasi UIN Suska Riau memeriksa kesesuaian profil akademik terhadap aturan resmi kampus secara transparan dan deterministik.
            </p>

            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="{{ route('peluang.index') }}" class="px-6 py-3.5 rounded-xl bg-indigo-600 text-white font-semibold shadow-md hover:bg-indigo-700 hover:shadow-lg transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>Jelajahi Lowongan Magang</span>
                </a>
                <a href="{{ route('login') }}" class="px-6 py-3.5 rounded-xl bg-white text-slate-700 font-semibold border border-slate-300 hover:bg-slate-50 transition">
                    Masuk Portal Demo
                </a>
            </div>

            <!-- Ringkasan Statistik Data Demo -->
            <div class="mt-12 grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-3xl mx-auto text-left">
                <div class="p-4 bg-white rounded-xl border border-slate-200 shadow-xs">
                    <p class="text-2xl font-bold text-indigo-600">{{ $opportunityCount }}</p>
                    <p class="text-xs text-slate-500 font-medium">Lowongan Aktif</p>
                </div>
                <div class="p-4 bg-white rounded-xl border border-slate-200 shadow-xs">
                    <p class="text-2xl font-bold text-indigo-600">{{ $companyCount }}</p>
                    <p class="text-xs text-slate-500 font-medium">Mitra Industri</p>
                </div>
                <div class="p-4 bg-white rounded-xl border border-slate-200 shadow-xs">
                    <p class="text-2xl font-bold text-indigo-600">{{ $institutionCount }}</p>
                    <p class="text-xs text-slate-500 font-medium">Kampus Pilot</p>
                </div>
                <div class="p-4 bg-white rounded-xl border border-slate-200 shadow-xs">
                    <p class="text-2xl font-bold text-indigo-600">{{ $programCount }}</p>
                    <p class="text-xs text-slate-500 font-medium">Program Studi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3 Langkah Alur Inti -->
    <section id="cara-kerja" class="py-16 bg-white border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Tiga Langkah Menuju Kepastian Magang</h2>
                <p class="mt-3 text-slate-600">Alur sederhana dan jujur, tanpa prediksi yang menjanjikan penerimaan atau konversi sepihak.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col">
                    <div class="w-12 h-12 rounded-xl bg-indigo-600 text-white font-bold flex items-center justify-center text-lg mb-4">
                        1
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Temukan Peluang</h3>
                    <p class="text-slate-600 text-sm leading-relaxed mb-4">
                        Lihat daftar peluang magang yang terverifikasi, lengkap dengan status kerja sama, tenggat pendaftaran, dan tanggal pembaruan data.
                    </p>
                    <span class="mt-auto text-xs font-semibold text-indigo-600">Katalog Terbuka & Terstruktur</span>
                </div>

                <!-- Step 2 -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col">
                    <div class="w-12 h-12 rounded-xl bg-indigo-600 text-white font-bold flex items-center justify-center text-lg mb-4">
                        2
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Periksa Syarat (Eligibility Lens)</h3>
                    <p class="text-slate-600 text-sm leading-relaxed mb-4">
                        Mesin evaluasi deterministik mencocokkan profil semester, SKS, dan aturan prodi yang telah disahkan, lengkap dengan alasan per syarat.
                    </p>
                    <span class="mt-auto text-xs font-semibold text-indigo-600">Keputusan Aturan Eksplisit</span>
                </div>

                <!-- Step 3 -->
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col">
                    <div class="w-12 h-12 rounded-xl bg-indigo-600 text-white font-bold flex items-center justify-center text-lg mb-4">
                        3
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Lanjut ke Kanal Resmi</h3>
                    <p class="text-slate-600 text-sm leading-relaxed mb-4">
                        Buka tautan lamaran resmi mitra perusahaan dan catat status tindak lanjut sebagai log pribadi mahasiswa.
                    </p>
                    <span class="mt-auto text-xs font-semibold text-indigo-600">Pencatatan Tindak Lanjut</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Transparansi Status (Section 4 Spesifikasi) -->
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-indigo-900 text-white rounded-3xl p-8 sm:p-12 shadow-xl">
                <div class="max-w-3xl">
                    <span class="text-xs font-bold uppercase tracking-wider text-indigo-300">Prinsip Transparansi MVP</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold mt-2 mb-4">Apa Arti Status di MAGANGNUSA?</h2>
                    <p class="text-indigo-200 text-sm sm:text-base leading-relaxed mb-8">
                        Kami tidak menggabungkan status menjadi satu label "terverifikasi". Semua status dipisahkan secara tegas agar mahasiswa mendapatkan informasi yang jujur:
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 text-sm">
                    <div class="bg-indigo-800/60 p-5 rounded-xl border border-indigo-700/60">
                        <p class="font-bold text-white mb-1">1. Kerja Sama Institusi</p>
                        <p class="text-indigo-200 text-xs">Terverifikasi · Belum Diketahui · Kedaluwarsa</p>
                    </div>
                    <div class="bg-indigo-800/60 p-5 rounded-xl border border-indigo-700/60">
                        <p class="font-bold text-white mb-1">2. Status Peluang</p>
                        <p class="text-indigo-200 text-xs">Aktif · Ditutup · Belum Diverifikasi · Kedaluwarsa</p>
                    </div>
                    <div class="bg-indigo-800/60 p-5 rounded-xl border border-indigo-700/60">
                        <p class="font-bold text-white mb-1">3. Aturan Akademik</p>
                        <p class="text-indigo-200 text-xs">Disahkan · Belum Lengkap · Perlu Konfirmasi</p>
                    </div>
                    <div class="bg-indigo-800/60 p-5 rounded-xl border border-indigo-700/60">
                        <p class="font-bold text-white mb-1">4. Hasil Eligibility Lens</p>
                        <p class="text-indigo-200 text-xs">Memenuhi · Tidak Memenuhi · Perlu Konfirmasi</p>
                    </div>
                    <div class="bg-indigo-800/60 p-5 rounded-xl border border-indigo-700/60 col-span-1 sm:col-span-2">
                        <p class="font-bold text-white mb-1">Batasan Hukum & Akademik</p>
                        <p class="text-indigo-200 text-xs leading-relaxed">
                            "Memenuhi" berarti mahasiswa cocok dengan aturan yang tercatat pada versi dan tanggal tertentu. Itu bukan jaminan izin final kampus atau jaminan diterima perusahaan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
