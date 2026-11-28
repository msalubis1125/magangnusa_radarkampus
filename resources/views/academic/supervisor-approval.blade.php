<x-app-layout title="Persetujuan Dosen Pembimbing — MAGANGNUSA">
    <div class="py-8 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        @php
            $studentProfile = $application->user->studentProfile;
            $program = $studentProfile?->program;
            $institution = $program?->institution;
            $institutionName = $institution?->clean_name ?? 'Institut Teknologi Bandung';
            $facultySeal = $institution?->official_seal_text ?? 'Sekolah Teknik Elektro dan Informatika (STEI)';
            $logoUrl = $institution?->logo_url ?? asset('images/academic/itb.svg');
            $institutionCode = $institution?->code ?? 'ITB';
        @endphp
        
        <!-- Header Akademik Dinamis Kampus -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs">
            <div class="flex items-center gap-4 pb-6 border-b border-slate-100">
                <div class="w-16 h-16 rounded-2xl bg-white p-1 border-2 border-slate-900/10 flex items-center justify-center shrink-0 shadow-sm overflow-hidden">
                    <img src="{{ $logoUrl }}" alt="{{ $institutionName }}" class="w-full h-full object-contain">
                </div>
                <div>
                    <span class="text-3xs uppercase font-extrabold tracking-wider text-brand-navy-800 bg-brand-navy-50 px-2.5 py-0.5 rounded-full border border-brand-navy-200">
                        {{ $facultySeal }}
                    </span>
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">
                        Persetujuan Pembimbing dan Pengesahan Magang Industri
                    </h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $institutionName }} · Konfirmasi Ekuivalensi 20 SKS Jalur MBKM
                    </p>
                </div>
            </div>

            <!-- Rincian Mahasiswa, Mitra, & Dosen Pembimbing -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-6">
                <!-- Info Mahasiswa -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                    <span class="text-3xs font-extrabold uppercase tracking-wider text-slate-400 block">Identitas Mahasiswa</span>
                    <h3 class="text-sm font-extrabold text-slate-900">{{ $application->user->name }}</h3>
                    <p class="text-xs text-slate-600 font-mono">NIM: {{ $application->user->studentProfile?->nim ?? '13521001' }}</p>
                    <p class="text-xs text-slate-600">{{ $application->user->studentProfile?->program?->name ?? 'Teknik Informatika (S1)' }}</p>
                    <div class="pt-2 flex items-center gap-3 text-2xs text-slate-500">
                        <span>Semester: <strong>{{ $application->user->studentProfile?->semester ?? 5 }}</strong></span>
                        <span>SKS: <strong>{{ $application->user->studentProfile?->sks_completed ?? 90 }}</strong></span>
                        <span>IPK: <strong class="text-emerald-700">{{ number_format($application->user->studentProfile?->gpa ?? 3.45, 2) }}</strong></span>
                    </div>
                </div>

                <!-- Info Perusahaan Mitra -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                    <span class="text-3xs font-extrabold uppercase tracking-wider text-slate-400 block">Mitra Industri Penerima</span>
                    <h3 class="text-sm font-extrabold text-slate-900">{{ $application->opportunity->company->name }}</h3>
                    <p class="text-xs text-brand-corporate-700 font-bold">Posisi: {{ $application->opportunity->title }}</p>
                    <p class="text-xs text-slate-500">Durasi: 24 Minggu / 960 Jam (20 SKS)</p>
                    <div class="pt-2">
                        <span class="px-2.5 py-0.5 rounded-full text-2xs font-extrabold bg-emerald-100 text-emerald-900 border border-emerald-300">
                            Status: {{ $application->status === \App\Models\ApplicationLog::STATUS_APPROVED_DOSEN ? 'Disahkan Resmi Dosen' : 'Diterima Perusahaan' }}
                        </span>
                    </div>
                </div>

                <!-- Info Dosen Pembimbing Akademik -->
                <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-200 space-y-2">
                    <span class="text-3xs font-extrabold uppercase tracking-wider text-indigo-700 block">Dosen Pembimbing (DPL)</span>
                    <h3 class="text-sm font-extrabold text-slate-900">{{ $application->supervisor?->name ?? 'Dr. Eng. Hendra Wijaya, S.T., M.T.' }}</h3>
                    <p class="text-xs text-slate-600 font-mono">NIP: 198008172005011002</p>
                    <p class="text-xs text-slate-600">{{ $facultySeal }}</p>
                    <div class="pt-2">
                        <span class="px-2.5 py-0.5 rounded-full text-2xs font-extrabold bg-indigo-100 text-indigo-900 border border-indigo-300">
                            Wewenang E-Signature SHA-256
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hasil Audit Penjadwalan AI (Milestone 5 Fase) -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-2xs font-extrabold bg-purple-100 text-purple-800 px-2.5 py-0.5 rounded-full">
                            Gemini AI Scheduler
                        </span>
                        <h2 class="text-base font-bold text-slate-900">Audit Rencana & Milestone Magang (24 Minggu)</h2>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Diselaraskan dengan beban 960 jam kerja kurikulum MBKM STEI ITB.
                    </p>
                </div>
            </div>

            @if ($application->schedule_ai_summary)
                <div class="p-4 rounded-2xl bg-purple-50/70 border border-purple-200 text-xs text-purple-950 font-medium leading-relaxed">
                    {{ $application->schedule_ai_summary }}
                </div>
            @endif

            <!-- Runtutan Milestone -->
            <div class="space-y-3">
                @if (is_array($application->schedule_milestones))
                    @foreach ($application->schedule_milestones as $ms)
                        <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/40 flex items-start gap-4">
                            <span class="px-2.5 py-1 rounded-xl text-3xs font-mono font-extrabold bg-slate-900 text-white shrink-0">
                                {{ $ms['weeks'] ?? 'Minggu' }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <h4 class="text-xs font-bold text-slate-900">{{ $ms['phase'] ?? '-' }}</h4>
                                <p class="text-2xs text-slate-600 mt-0.5 leading-relaxed">{{ $ms['activities'] ?? '-' }}</p>
                                <p class="text-3xs text-indigo-700 font-semibold mt-1">Target Luaran: {{ $ms['deliverables'] ?? '-' }}</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-xs text-slate-400 italic">Milestone terstruktur standar MBKM 20 SKS berlaku.</p>
                @endif
            </div>
        </div>

        <!-- Formulir Pengesahan Dosen Pembimbing (Tanda Tangan Digital) -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border-2 border-emerald-500/40 shadow-xs space-y-6">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Pengesahan Dosen Pembimbing {{ $institutionCode }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Dengan menyetujui, Anda meresmikan magang mahasiswa dan menerbitkan Surat Tugas resmi ber-barcode verifikasi integritas digital (Segel Kriptografis SHA-256).
                </p>
            </div>

            @if ($application->status === \App\Models\ApplicationLog::STATUS_APPROVED_DOSEN)
                <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-center space-y-2">
                    <span class="text-sm font-extrabold text-emerald-900 block">✓ Magang Ini Telah Resmi Disahkan Dosen Pembimbing</span>
                    <p class="text-xs text-emerald-800">Nomor Surat Resmi: <strong class="font-mono">{{ $application->official_letter_number }}</strong></p>
                    <a href="{{ route('surat.tugas', $token) }}" 
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-xs transition mt-2">
                        <span>Lihat & Cetak Surat Tugas Resmi (E-Signature) &rarr;</span>
                    </a>
                </div>
            @else
                <form action="{{ route('dosen.approve', $token) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="supervisor_notes" class="block text-xs font-bold text-slate-700 mb-1">
                            Catatan Bimbingan / Arahan Akademik:
                        </label>
                        <textarea name="supervisor_notes" id="supervisor_notes" rows="3" required
                            class="w-full text-xs rounded-xl border-slate-200 focus:border-indigo-500 focus:ring focus:ring-indigo-200"
                            placeholder="Contoh: Disetujui untuk ekuivalensi 20 SKS MBKM. Mahasiswa wajib melapor setiap minggu ke logbook SIAKAD ITB.">Disetujui untuk pelaksanaan magang industri 20 SKS MBKM STEI ITB.</textarea>
                    </div>

                    <button type="submit" 
                        class="w-full py-3.5 px-6 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-md shadow-emerald-600/20 transition flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>SETUJUI & TERBITKAN SURAT TUGAS RESMI (E-SIGNATURE)</span>
                    </button>
                </form>
            @endif
        </div>

    </div>
</x-app-layout>
