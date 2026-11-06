<x-app-layout title="Katalog Peluang Magang — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Halaman Katalog -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-indigo-700 bg-indigo-100 px-2.5 py-0.5 rounded mb-2">
                        Katalog Terbuka Mahasiswa
                    </span>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Peluang Magang Terverifikasi</h1>
                    <p class="text-slate-600 text-sm mt-1 max-w-2xl leading-relaxed">
                        Jelajahi posisi magang industri dengan status kerja sama, tenggat, dan persyaratan yang transparan sebelum mengajukan lamaran resmi.
                    </p>
                </div>

                <div class="bg-indigo-50 border border-indigo-200 rounded-2xl p-4 max-w-md text-xs text-indigo-900 flex items-start gap-3">
                    <span class="text-base shrink-0 mt-0.5">🛡️</span>
                    <div>
                        <p class="font-bold mb-0.5">Katalog Aktif &amp; Terverifikasi:</p>
                        <p class="text-2xs text-indigo-800 leading-relaxed">Seluruh lowongan pada katalog ini aktif dan terbuka. Lowongan yang melewati batas tenggat (deadline) otomatis diarsipkan dari publik guna mencegah informasi yang menyesatkan mahasiswa.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Komponen Livewire Katalog Interaktif -->
        <livewire:opportunity-catalog />

    </div>
</x-app-layout>
