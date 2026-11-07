<x-app-layout title="Katalog Peluang Magang — MAGANGNUSA">
    <div class="py-6 sm:py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Halaman Katalog (Canva Page 2 Style) -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-2xs relative overflow-hidden">
            <!-- Subtle Decorative Ecosystem Arc on Top-Right -->
            <div class="absolute -top-10 -right-10 w-48 h-48 pointer-events-none opacity-20 sm:opacity-30">
                <svg viewBox="0 0 200 200" fill="none" class="w-full h-full">
                    <circle cx="100" cy="100" r="80" stroke="#0066CC" stroke-width="8" stroke-dasharray="10 10"/>
                    <circle cx="60" cy="40" r="16" fill="#02A4A8"/>
                    <circle cx="140" cy="40" r="16" fill="#0066CC"/>
                    <circle cx="160" cy="120" r="16" fill="#FABF01"/>
                    <circle cx="40" cy="120" r="16" fill="#0A2540"/>
                </svg>
            </div>

            <div class="relative z-10 max-w-3xl space-y-2">
                <h1 class="text-2xl sm:text-4xl font-black text-[#0A2540] tracking-tight">
                    Peluang Magang Terverifikasi
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-2xl">
                    Temukan kesempatan magang terbaik di perusahaan terverifikasi dan sesuai minatmu.
                </p>
            </div>
        </div>

        <!-- Komponen Livewire Katalog Interaktif (Canva Split Layout: Daftar + Peta) -->
        <livewire:opportunity-catalog />

    </div>
</x-app-layout>