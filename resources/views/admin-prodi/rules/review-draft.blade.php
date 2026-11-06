<x-app-layout title="Tinjau Draf Aturan AI — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-xs text-slate-500 mb-2 gap-2 items-center">
            <a href="{{ route('admin-prodi.dashboard') }}" class="hover:text-indigo-600">Dashboard Admin Prodi</a>
            <span>/</span>
            <a href="{{ route('admin-prodi.aturan.index') }}" class="hover:text-indigo-600">Aturan Akademik</a>
            <span>/</span>
            <span class="text-slate-800 font-medium">Tinjau Draf Ekstraksi AI</span>
        </nav>

        <!-- Header -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-full text-2xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                        Status: DRAF (Menunggu Persetujuan Admin)
                    </span>
                    <span class="text-xs bg-slate-100 text-slate-700 font-medium px-2 py-0.5 rounded">
                        {{ $program->name }}
                    </span>
                </div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tinjau & Koreksi Draf Regulasi Akademik</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Periksa kebenaran butir aturan terhadap dokumen bukti sebelum disahkan menjadi acuan aktif <strong>Eligibility Lens</strong>.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <form action="{{ route('admin-prodi.aturan.reject-draft', $draft->id) }}" method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin membatalkan dan menghapus draf aturan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                        class="px-4 py-2.5 rounded-xl border border-rose-300 bg-white text-rose-700 hover:bg-rose-50 font-semibold text-xs transition">
                        Batalkan / Hapus Draf
                    </button>
                </form>
            </div>
        </div>

        <!-- 2 Kolom: Sumber Dokumen (Kiri) vs Validasi & Pengesahan Aturan (Kanan) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Kolom Kiri: Dokumen Sumber (5 Kolom) -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Dokumen Sumber & Bukti Teks</span>
                    </h3>
                    <span class="text-3xs bg-purple-50 text-purple-700 px-2 py-0.5 rounded font-mono font-bold">
                        Adapter AI
                    </span>
                </div>

                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-xs font-mono text-slate-700 leading-relaxed max-h-[500px] overflow-y-auto whitespace-pre-wrap">
{{ $draft->notes }}
                </div>

                <div class="p-4 bg-amber-50/80 rounded-xl border border-amber-200 text-2xs text-amber-900 leading-relaxed space-y-1">
                    <strong>Batasan Keamanan AI:</strong>
                    <p>
                        Jika terdapat klausul yang salah dibaca atau nilai yang tidak sesuai dengan kebijakan program studi, Anda dapat mengubah angka dan operator langsung pada formulir di sebelah kanan.
                    </p>
                </div>
            </div>

            <!-- Kolom Kanan: Formulir Koreksi & Pengesahan (7 Kolom) -->
            <div class="lg:col-span-7 bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs">
                <h3 class="text-base font-bold text-slate-900 mb-1">Koreksi & Pengesahan Rule Set</h3>
                <p class="text-xs text-slate-500 mb-6">
                    Sesuaikan parameter jika diperlukan. Klik "Sahkan & Aktifkan" untuk menggantikan aturan aktif sebelumnya.
                </p>

                <form action="{{ route('admin-prodi.aturan.approve-draft', $draft->id) }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Meta Rule Set -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div>
                            <label for="version" class="block text-2xs font-bold text-slate-700 mb-1">Nama Versi Aturan:</label>
                            <input type="text" name="version" id="version" value="{{ old('version', $draft->version) }}" required
                                class="w-full text-xs rounded-xl border-slate-200 focus:border-indigo-500 focus:ring focus:ring-indigo-200 font-semibold">
                        </div>

                        <div>
                            <label for="effective_date" class="block text-2xs font-bold text-slate-700 mb-1">Tanggal Berlaku:</label>
                            <input type="date" name="effective_date" id="effective_date" 
                                value="{{ old('effective_date', $draft->effective_date->format('Y-m-d')) }}" required
                                class="w-full text-xs rounded-xl border-slate-200 focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                        </div>
                    </div>

                    <!-- Butir-Butir Aturan yang Diekstrak -->
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Butir Syarat Deterministik:</h4>
                        
                        <div class="space-y-4">
                            @foreach ($draft->rules as $rule)
                                <div class="p-4 rounded-xl border border-slate-200 bg-white hover:border-indigo-300 transition space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                                            <span class="text-xs font-bold text-slate-900">{{ $rule->label }}</span>
                                        </div>
                                        <span class="text-3xs font-mono bg-slate-100 text-slate-600 px-2 py-0.5 rounded">
                                            {{ $rule->rule_type }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                        <div>
                                            <label class="block text-3xs font-semibold text-slate-500 mb-0.5">Operator:</label>
                                            <select name="rules[{{ $rule->id }}][operator]" 
                                                class="w-full text-xs rounded-lg border-slate-200 font-mono font-bold">
                                                <option value=">=" {{ $rule->operator === '>=' ? 'selected' : '' }}>&gt;= (Lebih dari sama dengan)</option>
                                                <option value="==" {{ $rule->operator === '==' ? 'selected' : '' }}>== (Tepat sama dengan)</option>
                                                <option value="<=" {{ $rule->operator === '<=' ? 'selected' : '' }}>&lt;= (Kurang dari sama dengan)</option>
                                                <option value="!=" {{ $rule->operator === '!=' ? 'selected' : '' }}>!= (Tidak sama dengan)</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-3xs font-semibold text-slate-500 mb-0.5">Nilai Acuan:</label>
                                            <input type="text" name="rules[{{ $rule->id }}][expected_value]" 
                                                value="{{ old("rules.{$rule->id}.expected_value", $rule->expected_value) }}" required
                                                class="w-full text-xs rounded-lg border-slate-200 font-mono font-bold text-indigo-700">
                                        </div>

                                        <div>
                                            <label class="block text-3xs font-semibold text-slate-500 mb-0.5">Kutipan Sumber / Bukti:</label>
                                            <input type="text" name="rules[{{ $rule->id }}][source_reference]" 
                                                value="{{ old("rules.{$rule->id}.source_reference", $rule->source_reference) }}"
                                                class="w-full text-xs rounded-lg border-slate-200">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-xs font-bold text-slate-700 mb-1">Catatan Pengesahan Admin (Opsional):</label>
                        <textarea name="notes" id="notes" rows="2" placeholder="Catatan rapat program studi atau SK pengesahan..."
                            class="w-full text-xs rounded-xl border-slate-200 focus:border-indigo-500 focus:ring focus:ring-indigo-200"></textarea>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <a href="{{ route('admin-prodi.aturan.index') }}" class="text-xs text-slate-500 hover:underline">
                            &larr; Simpan sebagai Draf dan Kembali
                        </a>

                        <button type="submit" 
                            class="py-3 px-6 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Sahkan Rule Set (Aktifkan untuk Evaluasi)</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>
</x-app-layout>
