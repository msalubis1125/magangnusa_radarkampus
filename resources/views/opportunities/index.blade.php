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

                <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 max-w-sm text-xs text-amber-800">
                    <p class="font-semibold mb-0.5">Pedoman Transparansi:</p>
                    <p>Status kerja sama kampus dan status lowongan dicatat secara terpisah agar tidak menyesatkan mahasiswa.</p>
                </div>
            </div>
        </div>

        <!-- Komponen Livewire Katalog Interaktif -->
        <livewire:opportunity-catalog />

    </div>
</x-app-layout>
