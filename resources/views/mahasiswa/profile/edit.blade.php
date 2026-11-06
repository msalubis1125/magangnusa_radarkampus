<x-app-layout title="Edit Profil Akademik Mahasiswa — MAGANGNUSA">
    <div class="py-8 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-xs text-slate-500 mb-6 gap-2 items-center">
            <a href="{{ route('mahasiswa.dashboard') }}" class="hover:text-indigo-600">Dashboard Mahasiswa</a>
            <span>/</span>
            <span class="text-slate-800 font-medium">Ubah Profil Akademik</span>
        </nav>

        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs">
            <div class="mb-6">
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-blue-700 bg-blue-100 px-2.5 py-0.5 rounded mb-1">
                    Profil Mahasiswa
                </span>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Atribut Minimum Kelayakan Akademik</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Data di bawah ini digunakan oleh mesin deterministik <strong>Eligibility Lens</strong> untuk memeriksa kesesuaian syarat resmi program studi Anda.
                </p>
            </div>

            <form action="{{ route('mahasiswa.profil.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Program Studi & Kampus (Readonly) -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 grid sm:grid-cols-2 gap-3 text-xs">
                    <div>
                        <span class="text-slate-400 block font-medium">Program Studi</span>
                        <span class="font-bold text-slate-900 text-sm">{{ $profile->program->name ?? 'Sistem Informasi (S1)' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block font-medium">Institusi Perguruan Tinggi</span>
                        <span class="font-bold text-slate-900 text-sm">{{ $profile->program->institution->name ?? 'UIN Suska Riau' }}</span>
                    </div>
                </div>

                <!-- NIM & Status Kemahasiswaan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nim" class="block text-xs font-bold text-slate-700 mb-1">Nomor Induk Mahasiswa (NIM) <span class="text-rose-500">*</span></label>
                        <input type="text" name="nim" id="nim" value="{{ old('nim', $profile->nim) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-mono focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="academic_status" class="block text-xs font-bold text-slate-700 mb-1">Status Kemahasiswaan <span class="text-rose-500">*</span></label>
                        <select name="academic_status" id="academic_status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="aktif" {{ old('academic_status', $profile->academic_status) === 'aktif' ? 'selected' : '' }}>Aktif (Terdaftar KRS)</option>
                            <option value="cuti" {{ old('academic_status', $profile->academic_status) === 'cuti' ? 'selected' : '' }}>Cuti Akademik</option>
                            <option value="lulus" {{ old('academic_status', $profile->academic_status) === 'lulus' ? 'selected' : '' }}>Lulus</option>
                        </select>
                    </div>
                </div>

                <!-- Semester, SKS, IPK -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="semester" class="block text-xs font-bold text-slate-700 mb-1">Semester Aktif <span class="text-rose-500">*</span></label>
                        <input type="number" name="semester" id="semester" min="1" max="14" value="{{ old('semester', $profile->semester) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="sks_completed" class="block text-xs font-bold text-slate-700 mb-1">SKS Kumulatif Lulus <span class="text-rose-500">*</span></label>
                        <input type="number" name="sks_completed" id="sks_completed" min="0" max="160" value="{{ old('sks_completed', $profile->sks_completed) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <span class="text-2xs text-slate-400 mt-0.5 block">Jumlah SKS lulus di transkrip akademik.</span>
                    </div>

                    <div>
                        <label for="gpa" class="block text-xs font-bold text-slate-700 mb-1">IPK Terakhir <span class="text-rose-500">*</span></label>
                        <input type="number" step="0.01" name="gpa" id="gpa" min="0.00" max="4.00" value="{{ old('gpa', number_format($profile->gpa, 2)) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <!-- Catatan Fokus / Minat -->
                <div>
                    <label for="notes" class="block text-xs font-bold text-slate-700 mb-1">Konsentrasi / Peminatan Bidang (Opsional)</label>
                    <textarea name="notes" id="notes" rows="2" placeholder="Contoh: Rekayasa Perangkat Lunak / Analisis Data & Sistem Enterprise..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('notes', $profile->notes) }}</textarea>
                </div>

                <!-- Tombol Aksi -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('mahasiswa.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition">
                        Simpan Perubahan Profil &rarr;
                    </button>
                </div>

            </form>
        </div>

    </div>
</x-app-layout>
