<x-app-layout title="Katalog Peluang Magang — MAGANGNUSA">
    <div class="py-6 sm:py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Halaman Katalog (Dribbble Modern Style) -->
        <div class="backdrop-blur-md bg-white/90 p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 text-3xs font-extrabold uppercase tracking-wider text-indigo-700 bg-indigo-50 border border-indigo-200/60 px-3 py-1 rounded-full mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                        <span>Katalog Terbuka Mahasiswa</span>
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Peluang Magang Terverifikasi</h1>
                    <p class="text-slate-500 text-xs sm:text-sm mt-1.5 leading-relaxed">
                        Jelajahi posisi magang industri dengan status kerja sama, tenggat pendaftaran, dan verifikasi kurikulum prodi yang transparan sebelum mengajukan lamaran resmi.
                    </p>
                </div>

                <div class="bg-indigo-50/80 border border-indigo-200/70 rounded-2xl p-4 sm:p-5 lg:max-w-md text-xs text-indigo-950 flex items-start gap-3.5 shadow-2xs">
                    <div class="w-8 h-8 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-2xs">
                        🛡️
                    </div>
                    <div>
                        <p class="font-extrabold text-indigo-900 text-xs mb-0.5">Katalog Aktif &amp; Terverifikasi</p>
                        <p class="text-3xs text-indigo-800 leading-relaxed">
                            Seluruh lowongan pada katalog ini aktif dan terbuka. Lowongan yang melewati batas tenggat (deadline) otomatis diarsipkan dari publik guna mencegah informasi yang menyesatkan mahasiswa.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Komponen Livewire Katalog Interaktif -->
        <livewire:opportunity-catalog />

    </div>
</x-app-layout>
