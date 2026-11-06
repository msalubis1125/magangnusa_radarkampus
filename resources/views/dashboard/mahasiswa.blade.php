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
                <div class="text-left sm:text-right">
                    <p class="text-xs text-slate-400">Kampus Terdaftar</p>
                    <p class="font-bold text-slate-800 text-sm">{{ $profile?->program?->institution?->name ?? 'UIN Suska Riau [SIMULASI]' }}</p>
                    <p class="text-xs text-indigo-600 font-medium">{{ $profile?->program?->name ?? 'Sistem Informasi' }}</p>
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
                    <p class="text-lg font-bold text-indigo-600 mt-0.5">{{ $profile?->semester ?? '-' }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">SKS Kumulatif</p>
                    <p class="text-lg font-bold text-indigo-600 mt-0.5">{{ $profile?->sks_completed ?? '-' }} SKS</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Indeks Prestasi (IPK)</p>
                    <p class="text-lg font-bold text-emerald-600 mt-0.5">{{ number_format($profile?->gpa ?? 0, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Rencana Irisan Berikutnya: Peluang & Eligibility Lens -->
        <div class="grid md:grid-cols-2 gap-6">
            <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900">Eligibility Lens (Pengecekan Syarat)</h2>
                    <span class="text-2xs bg-indigo-50 text-indigo-600 font-semibold px-2 py-0.5 rounded-full">Irisan 3</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Mesin evaluasi deterministik backend akan memeriksa kecocokan data semester ({{ $profile?->semester }}), SKS ({{ $profile?->sks_completed }}), dan IPK ({{ number_format($profile?->gpa ?? 0, 2) }}) terhadap aturan akademik prodi yang telah disahkan.
                </p>
                <div class="p-3 bg-amber-50 rounded-lg border border-amber-200 text-xs text-amber-800">
                    <strong>Prinsip MVP:</strong> Hasil kelayakan bersifat aturan eksplisit ("Memenuhi pada aturan tercatat", "Perlu Konfirmasi", atau "Tidak Memenuhi"), bukan prediksi probabilistik AI.
                </div>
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
