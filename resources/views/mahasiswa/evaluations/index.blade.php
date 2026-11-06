<x-app-layout title="Riwayat Evaluasi Kelayakan — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-xs text-slate-500 mb-6 gap-2 items-center">
            <a href="{{ route('mahasiswa.dashboard') }}" class="hover:text-indigo-600">Dashboard Mahasiswa</a>
            <span>/</span>
            <span class="text-slate-800 font-medium">Riwayat Eligibility Lens</span>
        </nav>

        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Riwayat Evaluasi Eligibility Lens</h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Rekam jejak historis hasil pencocokan profil Anda terhadap aturan akademik prodi yang berlaku saat evaluasi dijalankan.
                    </p>
                </div>
                <a href="{{ route('peluang.index') }}" 
                    class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition">
                    Cari Lowongan Lain &rarr;
                </a>
            </div>
        </div>

        @if ($evaluations->count() > 0)
            <div class="space-y-6">
                @foreach ($evaluations as $eval)
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                        
                        <!-- Header Evaluasi -->
                        <div class="p-6 bg-slate-50/70 border-b border-slate-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                            <div>
                                <span class="text-2xs font-bold uppercase tracking-wider text-slate-500 block mb-0.5">
                                    {{ $eval->opportunity->company->name }}
                                </span>
                                <h3 class="text-base font-bold text-slate-900">
                                    <a href="{{ route('peluang.show', $eval->opportunity_id) }}" class="hover:text-indigo-600">
                                        {{ $eval->opportunity->title }}
                                    </a>
                                </h3>
                                <div class="mt-1 flex items-center gap-2 text-2xs text-slate-400 font-mono">
                                    <span>Versi Aturan: <strong>{{ $eval->rule_version }}</strong></span>
                                    <span>·</span>
                                    <span>Dievaluasi pada: {{ $eval->evaluated_at->format('d M Y H:i') }}</span>
                                </div>
                            </div>

                            <div class="text-left sm:text-right">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $eval->result_badge_class }}">
                                    {{ $eval->result_label }}
                                </span>
                            </div>
                        </div>

                        <!-- Ringkasan Alasan -->
                        <div class="p-6">
                            <p class="text-xs text-slate-700 font-medium mb-4">{{ $eval->overall_summary }}</p>

                            <!-- Breakdown Butir Syarat -->
                            <h4 class="text-2xs font-bold text-slate-400 uppercase tracking-wider mb-3">Rincian Hasil per Butir Syarat Akademik:</h4>
                            
                            <div class="grid sm:grid-cols-2 gap-3">
                                @foreach ($eval->items as $item)
                                    <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col justify-between">
                                        <div class="flex items-center justify-between gap-2 mb-1.5">
                                            <span class="text-xs font-bold text-slate-900">{{ $item->rule_label }}</span>
                                            <span class="px-2 py-0.5 rounded text-2xs font-bold {{ $item->result_badge_class }}">
                                                {{ $item->result_label }}
                                            </span>
                                        </div>
                                        <p class="text-2xs text-slate-600 leading-relaxed">{{ $item->reason }}</p>
                                        @if ($item->source_reference)
                                            <span class="text-3xs text-slate-400 font-mono mt-2 block">Sumber: {{ $item->source_reference }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-2xs text-slate-400">
                                <span>Nilai Profil saat Evaluasi: Semester {{ $eval->profile_snapshot['semester'] ?? '-' }} · {{ $eval->profile_snapshot['sks_completed'] ?? '-' }} SKS · IPK {{ number_format($eval->profile_snapshot['gpa'] ?? 0, 2) }}</span>
                                <a href="{{ route('peluang.show', $eval->opportunity_id) }}" class="text-indigo-600 font-semibold hover:underline">
                                    Buka Detail Peluang &rarr;
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach

                <div class="mt-6">
                    {{ $evaluations->links() }}
                </div>
            </div>
        @else
            <div class="p-12 text-center bg-white rounded-2xl border border-slate-200 max-w-lg mx-auto">
                <div class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-slate-900 mb-1">Belum Ada Evaluasi</h3>
                <p class="text-xs text-slate-500 mb-4">Anda belum pernah menjalankan pemeriksaan kelayakan terhadap lowongan magang apa pun.</p>
                <a href="{{ route('peluang.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-semibold">
                    Jelajahi Lowongan Magang
                </a>
            </div>
        @endif

    </div>
</x-app-layout>
