<x-app-layout title="Aturan Akademik Magang — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-xs text-slate-500 mb-2 gap-2 items-center" aria-label="Breadcrumb">
            <a href="{{ route('admin-prodi.dashboard') }}" class="hover:text-brand-navy-800 font-medium">Dashboard Admin Prodi</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-800 font-bold">Manajemen Aturan Akademik</span>
        </nav>

        <!-- Header -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-3xs font-extrabold uppercase tracking-wider px-3 py-1 rounded-full bg-brand-navy-50 text-brand-navy-800 border border-brand-navy-200">
                            {{ $program->name }}
                        </span>
                        <span class="text-3xs bg-slate-100 text-slate-700 font-bold px-2.5 py-0.5 rounded-full border border-slate-200">
                            {{ $program->institution->code }}
                        </span>
                    </div>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">Kumpulan Aturan Akademik (Rule Sets)</h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Aturan resmi yang dijadikan acuan deterministik oleh mesin <strong>Eligibility Lens</strong> untuk mengevaluasi kelayakan izin magang mahasiswa.
                    </p>
                </div>

                <div class="flex items-center gap-2.5 flex-wrap">
                    <a href="{{ route('admin-prodi.aturan.create-ai') }}" 
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white font-bold text-xs shadow-md shadow-purple-700/20 transition">
                        <svg class="w-4 h-4 text-purple-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                        <span>Ekstrak dari Dokumen (Gemini AI)</span>
                    </a>

                    <a href="{{ route('admin-prodi.aturan.create') }}" 
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-xs shadow-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Input Manual</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bagian Draf AI yang Menunggu Persetujuan (Human-in-the-Loop) -->
        @if ($draftRuleSets->isNotEmpty())
            <div class="bg-amber-50/90 border border-amber-300 rounded-2xl p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-amber-500 animate-ping"></span>
                        <h2 class="text-base font-bold text-amber-950">
                            Draf Aturan AI Menunggu Peninjauan Admin ({{ $draftRuleSets->count() }})
                        </h2>
                    </div>
                    <span class="text-2xs bg-amber-200 text-amber-900 font-bold px-2 py-0.5 rounded">
                        Belum Aktif
                    </span>
                </div>
                <p class="text-xs text-amber-900 leading-relaxed">
                    Kandidat aturan di bawah diekstrak dari dokumen oleh Gemini AI Adapter. Demi kepatuhan akademik, aturan ini <strong>TIDAK BERLAKU</strong> pada sistem sampai disetujui oleh Anda.
                </p>

                <div class="space-y-3">
                    @foreach ($draftRuleSets as $draft)
                        <div class="p-4 bg-white rounded-xl border border-amber-200 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <h3 class="text-sm font-bold text-slate-900">{{ $draft->version }}</h3>
                                    <span class="text-2xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-mono">
                                        {{ $draft->rules->count() }} Aturan Terdeteksi
                                    </span>
                                </div>
                                <p class="text-2xs text-slate-500 font-mono">
                                    Diekstrak: {{ $draft->created_at->format('d M Y H:i') }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin-prodi.aturan.review-draft', $draft->id) }}" 
                                    class="px-4 py-2 rounded-xl bg-purple-700 hover:bg-purple-800 text-white font-semibold text-xs shadow-xs transition flex items-center gap-1.5">
                                    <span>Tinjau Bukti & Sahkan</span>
                                    <span>&rarr;</span>
                                </a>

                                <form action="{{ route('admin-prodi.aturan.reject-draft', $draft->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin membatalkan draf ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-xl text-rose-600 hover:bg-rose-50 transition" title="Hapus Draf">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Versi Aturan Aktif -->
        <div class="space-y-4">
            <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Aturan Akademik yang Sedang Aktif</span>
            </h2>

            @if ($activeRuleSet)
                <div class="bg-white rounded-2xl border-2 border-emerald-500/40 shadow-xs overflow-hidden">
                    <div class="p-6 bg-emerald-50/40 border-b border-emerald-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="text-lg font-extrabold text-slate-900">Versi: {{ $activeRuleSet->version }}</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-2xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    Disahkan & Aktif
                                </span>
                            </div>
                            <p class="text-xs text-slate-500">
                                Berlaku sejak: <strong class="text-slate-700">{{ $activeRuleSet->effective_date->format('d M Y') }}</strong> · Disahkan oleh: <strong class="text-slate-700">{{ $activeRuleSet->approvedBy?->name ?? 'Admin Prodi' }}</strong>
                            </p>
                        </div>
                    </div>

                    <div class="p-6">
                        @if ($activeRuleSet->notes)
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-600 mb-4 whitespace-pre-line">
                                {{ $activeRuleSet->notes }}
                            </div>
                        @endif

                        <h4 class="text-2xs font-bold uppercase tracking-wider text-slate-400 mb-3">Butir Syarat Deterministik Aktif:</h4>
                        <div class="grid sm:grid-cols-2 gap-3">
                            @foreach ($activeRuleSet->rules as $rule)
                                <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/50">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="text-xs font-bold text-slate-900">{{ $rule->label }}</span>
                                        <span class="px-2 py-0.5 rounded text-2xs font-mono font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            {{ $rule->operator }} {{ $rule->expected_value }}
                                        </span>
                                    </div>
                                    @if ($rule->source_reference)
                                        <span class="text-2xs text-slate-400 font-mono block">Rujukan: {{ $rule->source_reference }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="p-8 text-center bg-white rounded-2xl border border-slate-200">
                    <p class="text-xs text-slate-500 mb-3">Belum ada aturan aktif yang disahkan untuk program studi ini.</p>
                    <a href="{{ route('admin-prodi.aturan.create-ai') }}" class="px-4 py-2 bg-purple-700 text-white rounded-xl text-xs font-semibold">
                        Ekstrak via AI
                    </a>
                </div>
            @endif
        </div>

        <!-- Riwayat Aturan Sebelumnya (Arsip) -->
        @if ($historyRuleSets->isNotEmpty())
            <div class="space-y-4 pt-4 border-t border-slate-200">
                <h2 class="text-base font-bold text-slate-700">Riwayat Versi Aturan Sebelumnya (Arsip Historis)</h2>
                <div class="space-y-3">
                    @foreach ($historyRuleSets as $hist)
                        <div class="p-4 bg-white rounded-xl border border-slate-200 flex items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span class="text-xs font-bold text-slate-800">{{ $hist->version }}</span>
                                    <span class="px-2 py-0.5 rounded text-3xs font-semibold bg-slate-100 text-slate-600">Arsip</span>
                                </div>
                                <p class="text-2xs text-slate-400">
                                    Berlaku: {{ $hist->effective_date->format('d M Y') }} · Penyetuju: {{ $hist->approvedBy?->name ?? '-' }}
                                </p>
                            </div>
                            <span class="text-2xs font-mono text-slate-500">{{ $hist->rules->count() }} aturan</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
