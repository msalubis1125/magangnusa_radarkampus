<x-app-layout title="Dashboard Mahasiswa — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Profil Mahasiswa -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800">
                            Peran: {{ $user->role_label }}
                        </span>
                        <span class="text-xs bg-amber-100 text-amber-800 font-medium px-2 py-0.5 rounded">
                            DATA SIMULASI
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ $user->name }}</h1>
                    <p class="text-sm text-slate-500 font-mono mt-0.5">{{ $user->email }} · {{ $user->phone }}</p>
                </div>
                <div class="flex flex-col sm:items-end gap-2">
                    <div class="text-left sm:text-right">
                        <p class="text-xs text-slate-400">Kampus & Program Studi</p>
                        <p class="font-bold text-slate-800 text-sm">{{ $profile?->program?->institution?->name ?? 'UIN Suska Riau [SIMULASI]' }}</p>
                        <p class="text-xs text-indigo-600 font-medium">{{ $profile?->program?->name ?? 'Sistem Informasi' }}</p>
                    </div>
                    <div class="flex items-center gap-2 mt-1">
                        <a href="{{ route('mahasiswa.profil.edit') }}" 
                            class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition">
                            Ubah Profil
                        </a>
                        <a href="{{ route('mahasiswa.evaluasi.index') }}" 
                            class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold text-xs transition">
                            Riwayat Evaluasi
                        </a>
                    </div>
                </div>
            </div>

            <!-- Kartu Atribut Minimum Akademik (untuk Eligibility Lens) -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-8 pt-6 border-t border-slate-100">
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">NIM</p>
                    <p class="text-lg font-bold text-slate-900 font-mono mt-0.5">{{ $profile?->nim ?? '-' }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Semester Aktif</p>
                    <p class="text-lg font-bold text-indigo-600 mt-0.5">Semester {{ $profile?->semester ?? '-' }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">SKS Kumulatif Lulus</p>
                    <p class="text-lg font-bold text-indigo-600 mt-0.5">{{ $profile?->sks_completed ?? '-' }} SKS</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Indeks Prestasi (IPK)</p>
                    <p class="text-lg font-bold text-emerald-600 mt-0.5">{{ number_format($profile?->gpa ?? 0, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Bagian Status Eligibility Lens & Peluang -->
        <div class="grid md:grid-cols-2 gap-6">
            <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900">Eligibility Lens Deterministik</h2>
                    <span class="text-2xs bg-emerald-100 text-emerald-800 font-semibold px-2.5 py-0.5 rounded-full">Aktif di Backend</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Mesin evaluasi mencocokkan profil semester ({{ $profile?->semester }}), SKS ({{ $profile?->sks_completed }}), dan IPK ({{ number_format($profile?->gpa ?? 0, 2) }}) terhadap aturan akademik resmi yang telah disahkan oleh Admin Prodi SI UIN Suska Riau.
                </p>
                <div class="p-3 bg-amber-50 rounded-lg border border-amber-200 text-xs text-amber-800 mb-4">
                    <strong>Batas Hasil:</strong> "Memenuhi" berarti cocok dengan aturan yang tercatat pada versi dan tanggal evaluasi. Bukan jaminan izin final kampus atau jaminan diterima perusahaan.
                </div>
                <a href="{{ route('peluang.index') }}" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold text-xs text-center block transition">
                    Coba Evaluasi di Katalog Peluang &rarr;
                </a>
            </div>

            <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900">Katalog & Tindak Lanjut Peluang</h2>
                    <span class="text-2xs bg-indigo-50 text-indigo-600 font-semibold px-2 py-0.5 rounded-full">Irisan 1 & 4</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Daftar peluang yang telah diverifikasi oleh admin prodi dan mitra perusahaan. Mahasiswa dapat menyimpan lowongan dan mencatat status lamaran pribadi secara transparan.
                </p>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 text-xs text-slate-500">
                    Status saat ini: Fondasi autentikasi & profil minimum telah aktif di database.
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
