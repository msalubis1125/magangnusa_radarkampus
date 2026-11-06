<x-app-layout title="Ekstraksi Aturan AI — MAGANGNUSA">
    <div class="py-8 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-xs text-slate-500 mb-2 gap-2 items-center" aria-label="Breadcrumb">
            <a href="{{ route('admin-prodi.dashboard') }}" class="hover:text-brand-navy-800 font-medium">Dashboard Admin Prodi</a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('admin-prodi.aturan.index') }}" class="hover:text-brand-navy-800 font-medium">Aturan Akademik</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-800 font-bold">Ekstraksi Dokumen AI</span>
        </nav>

        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center gap-2 mb-2">
                <span class="px-2.5 py-0.5 rounded-full text-2xs font-bold bg-purple-100 text-purple-800 border border-purple-200">
                    Gemini AI Adapter (Draft Only)
                </span>
                <span class="text-xs bg-amber-100 text-amber-800 font-medium px-2 py-0.5 rounded">
                    DATA SIMULASI
                </span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Ekstrak Kandidat Aturan dari Pedoman / PKS</h1>
            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                Gunakan Gemini AI Adapter untuk membaca naskah panduan magang atau klausul kerja sama dan mengubahnya menjadi draf aturan terstruktur (SKS, semester, IPK, status akademik).
            </p>

            <!-- Prinsip Human-in-the-Loop & Transparansi -->
            <div class="mt-6 p-4 rounded-xl bg-purple-50/70 border border-purple-200 text-xs text-purple-950 space-y-1">
                <strong class="font-bold block flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span>Prinsip Keamanan & Kendali Manusia (Human-in-the-Loop):</span>
                </strong>
                <p class="leading-relaxed">
                    AI <strong>TIDAK BISA</strong> mengesahkan atau menerbitkan aturan secara langsung. Hasil ekstraksi selalu berstatus <code>draf</code> dan wajib diperiksa, disesuaikan, serta disahkan secara manual oleh Admin Program Studi sebelum aktif pada mesin evaluasi mahasiswa.
                </p>
            </div>
        </div>

        <!-- Formulir Ekstraksi -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs">
            <form action="{{ route('admin-prodi.aturan.extract-ai') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label for="version_name" class="block text-xs font-bold text-slate-800 mb-1">
                        Nama Versi Aturan (Opsional)
                    </label>
                    <input type="text" name="version_name" id="version_name" placeholder="Contoh: Kurikulum MBKM 2026 v2.0"
                        class="w-full text-xs rounded-xl border-slate-200 focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                    <p class="text-3xs text-slate-400 mt-1">Jika dikosongkan, nama versi akan otomatis digenerate.</p>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="source_text" class="block text-xs font-bold text-slate-800">
                            Tempel Teks Kutipan Dokumen Panduan / Silabus Magang:
                        </label>
                        <button type="button" onclick="fillSimulationSnippet()" 
                            class="text-2xs text-indigo-600 hover:text-indigo-800 font-semibold underline">
                            Isi Contoh Dokumen Simulasi
                        </button>
                    </div>
                    <textarea name="source_text" id="source_text" rows="8" required
                        placeholder="Tempelkan bab persyaratan mahasiswa magang dari dokumen PDF/Word di sini..."
                        class="w-full text-xs font-mono rounded-xl border-slate-200 focus:border-indigo-500 focus:ring focus:ring-indigo-200"></textarea>
                    <p class="text-3xs text-slate-400 mt-1">Dokumen teks dapat berupa klausul syarat semester, minimal SKS kelulusan, dan standar IPK.</p>
                </div>

                <!-- Unggah Berkas Alternatif -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <label for="document_file" class="block text-xs font-bold text-slate-800 mb-1">
                        Atau Unggah Berkas Teks Panduan (.txt / .md)
                    </label>
                    <input type="file" name="document_file" id="document_file" accept=".txt,.md"
                        class="text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="text-3xs text-slate-400 mt-1">Batas berkas maksimum 2MB. Hanya format teks murni yang diperbolehkan demi keamanan dokumen.</p>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('admin-prodi.aturan.index') }}" class="text-xs text-slate-600 hover:underline">
                        &larr; Kembali ke Daftar Aturan
                    </a>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin-prodi.aturan.create') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
                            Gunakan Input Manual Saja
                        </a>
                        <button type="submit" 
                            class="py-2.5 px-6 rounded-xl bg-purple-700 hover:bg-purple-800 text-white font-semibold text-xs shadow-xs transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                            </svg>
                            <span>Ekstrak Draf Regulasi</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>

    <script>
        function fillSimulationSnippet() {
            const snippet = `[DATA SIMULASI RESMI] BUKU PEDOMAN MAGANG & STUDI INDEPENDEN BERSERTIFIKAT (MBKM)
PROGRAM STUDI SISTEM INFORMASI (S1) - UIN SULTAN SYARIF KASIM RIAU

BAB III: KETENTUAN DAN PERSYARATAN MAHASISWA MAGANG INDUSTRI
Pasal 4: Syarat Akademik Minimum
1. Mahasiswa terdaftar sebagai mahasiswa aktif pada semester berjalan dan tidak sedang dalam masa cuti akademik.
2. Telah menempuh perkuliahan sekurang-kurangnya sampai semester 5 pada saat pendaftaran magang dibuka.
3. Telah lulus minimal 85 SKS kumulatif mata kuliah wajib program studi tanpa ada nilai E.
4. Memiliki Indeks Prestasi Kumulatif (IPK) minimal 3.20 yang dibuktikan melalui transkrip nilai resmi dari Sistem Informasi Akademik (SIAK).

Pasal 5: Konversi SKS
Program magang yang disetujui oleh Program Studi berhak memperoleh pengakuan konversi setara hingga 20 SKS mata kuliah MBKM setelah laporan akhir diseminarkan.`;
            document.getElementById('source_text').value = snippet;
            document.getElementById('version_name').value = 'MBKM SI UIN Suska 2026.2 (Simulasi)';
        }
    </script>
</x-app-layout>
