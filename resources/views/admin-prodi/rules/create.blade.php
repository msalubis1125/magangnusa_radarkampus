<x-app-layout title="Tetapkan Aturan Akademik Baru — MAGANGNUSA">
    <div class="py-8 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-xs text-slate-500 mb-6 gap-2 items-center">
            <a href="{{ route('admin-prodi.dashboard') }}" class="hover:text-indigo-600">Dashboard Admin Prodi</a>
            <span>/</span>
            <a href="{{ route('admin-prodi.aturan.index') }}" class="hover:text-indigo-600">Aturan Akademik</a>
            <span>/</span>
            <span class="text-slate-800 font-medium">Tetapkan Versi Baru</span>
        </nav>

        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs">
            <div class="mb-6">
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100 px-2.5 py-0.5 rounded mb-1">
                    {{ $program->name }}
                </span>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tetapkan Kumpulan Aturan Akademik Baru</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Aturan ini akan menjadi acuan resmi evaluasi <strong>Eligibility Lens</strong>. Menetapkan versi baru akan mengarsipkan versi aturan aktif sebelumnya.
                </p>
            </div>

            <form action="{{ route('admin-prodi.aturan.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="version" class="block text-xs font-bold text-slate-700 mb-1">Nomor / Nama Versi Aturan <span class="text-rose-500">*</span></label>
                        <input type="text" name="version" id="version" value="{{ old('version', '2026.1 - Kurikulum Terpadu') }}" required
                            placeholder="Contoh: 2026.1 atau Kurikulum MBKM v2.0"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="effective_date" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai Berlaku <span class="text-rose-500">*</span></label>
                        <input type="date" name="effective_date" id="effective_date" value="{{ old('effective_date', now()->toDateString()) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <!-- Parameter Syarat Akademik -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-4">
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Parameter Syarat Kelayakan Mahasiswa:</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="sks_minimum" class="block text-xs font-semibold text-slate-700 mb-1">SKS Lulus Minimum <span class="text-rose-500">*</span></label>
                            <input type="number" name="sks_minimum" id="sks_minimum" min="0" max="150" value="{{ old('sks_minimum', 90) }}" required
                                class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                            <span class="text-2xs text-slate-400 mt-0.5 block">Default: 90 SKS</span>
                        </div>

                        <div>
                            <label for="semester_minimum" class="block text-xs font-semibold text-slate-700 mb-1">Semester Minimal <span class="text-rose-500">*</span></label>
                            <input type="number" name="semester_minimum" id="semester_minimum" min="1" max="14" value="{{ old('semester_minimum', 5) }}" required
                                class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                            <span class="text-2xs text-slate-400 mt-0.5 block">Default: Semester 5</span>
                        </div>

                        <div>
                            <label for="gpa_minimum" class="block text-xs font-semibold text-slate-700 mb-1">IPK Minimal <span class="text-rose-500">*</span></label>
                            <input type="number" step="0.01" name="gpa_minimum" id="gpa_minimum" min="0.00" max="4.00" value="{{ old('gpa_minimum', '3.00') }}" required
                                class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white">
                            <span class="text-2xs text-slate-400 mt-0.5 block">Default: 3.00</span>
                        </div>
                    </div>
                </div>

                <!-- Dokumen Rujukan & Catatan -->
                <div>
                    <label for="source_reference" class="block text-xs font-bold text-slate-700 mb-1">Sumber Rujukan Dokumen Resmi</label>
                    <input type="text" name="source_reference" id="source_reference" value="{{ old('source_reference', 'Buku Pedoman Praktik Kerja Lapangan / Magang FST UIN Suska Riau 2026, Bab 3 Hal 14') }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label for="notes" class="block text-xs font-bold text-slate-700 mb-1">Catatan Pengesahan Prodi</label>
                    <textarea name="notes" id="notes" rows="2" placeholder="Catatan rapat dekanat atau keputusan prodi..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('notes') }}</textarea>
                </div>

                <!-- Tombol Submit -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin-prodi.aturan.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition">
                        Sahkan & Aktifkan Versi Aturan &rarr;
                    </button>
                </div>

            </form>
        </div>

    </div>
</x-app-layout>
