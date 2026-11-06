<x-app-layout title="Dashboard Perusahaan — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Scope Perusahaan -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-800">
                            Peran: {{ $user->role_label }}
                        </span>
                        <span class="text-xs bg-amber-100 text-amber-800 font-medium px-2 py-0.5 rounded">
                            DATA SIMULASI
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ $user->name }}</h1>
                    <p class="text-sm text-slate-500 font-mono mt-0.5">{{ $user->email }} · {{ $user->phone }}</p>
                </div>

                <div class="p-4 bg-purple-50/70 border border-purple-200 rounded-xl text-left sm:text-right">
                    <p class="text-xs text-purple-800 font-medium">Perusahaan Mitra Terkait (Server Scope)</p>
                    <p class="font-bold text-slate-900 text-sm mt-0.5">{{ $company?->name ?? 'PT Teknologi Nusantara Solusi' }}</p>
                    <p class="text-xs text-slate-600">{{ $company?->industry ?? 'Teknologi Informasi & Perangkat Lunak' }}</p>
                </div>
            </div>

            <!-- Kartu Metrik Perusahaan -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-8 pt-6 border-t border-slate-100">
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Status Kerja Sama Kemitraan</p>
                    <p class="text-sm font-bold text-emerald-600 mt-1 capitalize">{{ $company?->partnership_status ?? 'Terverifikasi' }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Kontak Person Resmi</p>
                    <p class="text-sm font-bold text-slate-800 mt-1">{{ $company?->contact_person ?? 'Budi Santoso' }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 col-span-2 sm:col-span-1">
                    <p class="text-xs text-slate-500 font-medium">Situs Resmi Perusahaan</p>
                    <a href="{{ $company?->website ?? '#' }}" target="_blank" class="text-xs font-semibold text-indigo-600 hover:underline mt-1 block truncate">
                        {{ $company?->website ?? 'https://tekno-nusantara.example.id' }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Ruang Lingkup Wewenang Perusahaan -->
        <div class="grid md:grid-cols-2 gap-6">
            <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900">Manajemen Peluang Magang</h2>
                    <span class="text-2xs bg-indigo-50 text-indigo-600 font-semibold px-2 py-0.5 rounded-full">Irisan 2</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Perusahaan dapat mendaftarkan posisi magang, persyaratan kualifikasi industri, batas tanggal penutupan, serta tautan langsung ke sistem pendaftaran resmi perusahaan.
                </p>
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 text-xs text-slate-500">
                    Pembatasan server aktif: Perusahaan hanya dapat mengelola lowongan miliknya sendiri.
                </div>
            </div>

            <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-slate-900">Batasan Aturan Akademik</h2>
                    <span class="text-2xs bg-purple-50 text-purple-700 font-semibold px-2 py-0.5 rounded-full">Prinsip Sistem</span>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Sesuai spesifikasi, admin perusahaan tidak dapat menerbitkan label kelayakan akademik kampus atau mengubah aturan prodi atas nama universitas.
                </p>
                <div class="p-3 bg-purple-50 rounded-lg border border-purple-200 text-xs text-purple-800">
                    Syarat perusahaan ditampilkan terpisah dari syarat akademik prodi.
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
