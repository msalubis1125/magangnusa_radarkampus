<x-app-layout title="Dashboard Admin Prodi — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Scope Admin Prodi -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                            Peran: {{ $user->role_label }}
                        </span>
                        <span class="text-xs bg-amber-100 text-amber-800 font-medium px-2 py-0.5 rounded">
                            DATA SIMULASI
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ $user->name }}</h1>
                    <p class="text-sm text-slate-500 font-mono mt-0.5">{{ $user->email }} · {{ $user->phone }}</p>
                </div>

                <div class="p-4 bg-emerald-50/70 border border-emerald-200 rounded-xl text-left sm:text-right">
                    <p class="text-xs text-emerald-800 font-medium">Cakupan Wewenang (Scoping Server-Side)</p>
                    <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $program?->name ?? 'Sistem Informasi (S1)' }}</p>
                    <p class="text-xs text-slate-600">{{ $institution?->name ?? 'UIN Sultan Syarif Kasim Riau' }}</p>
                </div>
            </div>

            <!-- Kartu Metrik Cakupan Prodi -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-8 pt-6 border-t border-slate-100">
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Mahasiswa Terdata di Prodi</p>
                    <p class="text-xl font-bold text-slate-900 mt-0.5">{{ $studentCount }} Mahasiswa</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Status Kerja Sama Institusi</p>
                    <p class="text-sm font-bold text-emerald-600 mt-1 capitalize">{{ $institution?->partnership_status ?? 'Terverifikasi' }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 col-span-2 sm:col-span-1">
                    <p class="text-xs text-slate-500 font-medium">Status Keanggotaan Akun</p>
                    <p class="text-sm font-bold text-indigo-600 mt-1 capitalize">{{ $membership?->status ?? 'Active' }}</p>
                </div>
            </div>
        </div>

        <!-- Modul Admin Prodi yang Akan Datang -->
        <div class="grid md:grid-cols-2 gap-6">
            <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900">Verifikasi Aturan Akademik (Rule Sets)</h2>
                    <span class="text-2xs bg-indigo-50 text-indigo-600 font-semibold px-2 py-0.5 rounded-full">Irisan 3</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Admin prodi memverifikasi syarat SKS minimum, semester, atau prasyarat mata kuliah magang. Setiap perubahan disimpan dengan riwayat versi, nama penyetuju, dan tanggal berlaku.
                </p>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 text-xs text-slate-500">
                    Pembatasan server aktif: Admin hanya dapat menyetujui aturan untuk prodi Sistem Informasi UIN Suska Riau.
                </div>
            </div>

            <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900">Verifikasi Peluang Terkait Prodi</h2>
                    <span class="text-2xs bg-indigo-50 text-indigo-600 font-semibold px-2 py-0.5 rounded-full">Irisan 2</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Meninjau lowongan mitra yang menargetkan mahasiswa prodi ini, memeriksa bukti kerja sama, dan menetapkan status pengakuan magang.
                </p>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 text-xs text-slate-500">
                    Status: Fondasi entitas database telah siap untuk menerima relasi lowongan.
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
