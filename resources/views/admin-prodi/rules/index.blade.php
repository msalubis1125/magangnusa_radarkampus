<x-app-layout title="Aturan Akademik Magang — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-xs text-slate-500 mb-6 gap-2 items-center">
            <a href="{{ route('admin-prodi.dashboard') }}" class="hover:text-indigo-600">Dashboard Admin Prodi</a>
            <span>/</span>
            <span class="text-slate-800 font-medium">Manajemen Aturan Akademik</span>
        </nav>

        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                            {{ $program->name }}
                        </span>
                        <span class="text-xs bg-slate-100 text-slate-700 font-medium px-2 py-0.5 rounded">
                            {{ $program->institution->code }}
                        </span>
                    </div>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Kumpulan Aturan Akademik (Rule Sets)</h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Aturan resmi yang dijadikan acuan deterministik oleh mesin <strong>Eligibility Lens</strong> untuk mengevaluasi kelayakan izin magang mahasiswa.
                    </p>
                </div>

                <a href="{{ route('admin-prodi.aturan.create') }}" 
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tetapkan Versi Aturan Baru</span>
                </a>
            </div>
        </div>

        <!-- Daftar Versi Aturan -->
        <div class="space-y-6">
            @forelse ($ruleSets as $set)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="p-6 bg-slate-50/70 border-b border-slate-200 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <h2 class="text-lg font-bold text-slate-900">Versi Aturan: {{ $set->version }}</h2>
                                @if ($set->status === 'disahkan')
                                    <span class="px-2.5 py-0.5 rounded-full text-2xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Aktif Digunakan (Disahkan)
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-2xs font-bold bg-slate-100 text-slate-600">
                                        Arsip / Kedaluwarsa
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500">
                                Berlaku sejak: {{ $set->effective_date->format('d M Y') }} · Penyetuju: <strong>{{ $set->approvedBy?->name ?? 'Admin Prodi' }}</strong>
                            </p>
                        </div>
                    </div>

                    <div class="p-6">
                        @if ($set->notes)
                            <p class="text-xs text-slate-600 italic mb-4">"{{ $set->notes }}"</p>
                        @endif

                        <h3 class="text-2xs font-bold uppercase tracking-wider text-slate-400 mb-3">Butir Syarat Deterministik:</h3>
                        <div class="grid sm:grid-cols-2 gap-3">
                            @foreach ($set->rules as $rule)
                                <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/50">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="text-xs font-bold text-slate-900">{{ $rule->label }}</span>
                                        <span class="px-2 py-0.5 rounded text-2xs font-mono font-bold bg-indigo-50 text-indigo-700">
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
            @empty
                <div class="p-12 text-center bg-white rounded-2xl border border-slate-200">
                    <p class="text-xs text-slate-500 mb-3">Belum ada aturan akademik yang ditetapkan untuk program studi ini.</p>
                    <a href="{{ route('admin-prodi.aturan.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-xs font-semibold">
                        Buat Aturan Pertama
                    </a>
                </div>
            @endforelse
        </div>

    </div>
</x-app-layout>
