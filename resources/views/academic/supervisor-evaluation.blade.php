<x-app-layout title="Pengesahan Nilai Akhir & Transkrip 20 SKS MBKM — Dosen Pembimbing">
    <div class="py-8 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8"
         x-data="{
             mentorScore: {{ $evaluation?->mentor_score ?? 92.5 }},
             rep: {{ old('supervisor_report_score', $evaluation?->supervisor_report_score ?? 94) }},
             cpl: {{ old('supervisor_cpl_score', $evaluation?->supervisor_cpl_score ?? 92) }},
             log: {{ old('supervisor_logbook_score', $evaluation?->supervisor_logbook_score ?? 96) }},
             get supervisorScore() {
                 return ((this.rep * 0.40) + (this.cpl * 0.35) + (this.log * 0.25)).toFixed(1);
             },
             get compositeScore() {
                 let s = (this.mentorScore * 0.60) + (parseFloat(this.supervisorScore) * 0.40);
                 return s.toFixed(1);
             },
             get gradeLetter() {
                 let s = parseFloat(this.compositeScore);
                 if (s >= 80) return 'A (4.00)';
                 if (s >= 73) return 'AB (3.50)';
                 if (s >= 65) return 'B (3.00)';
                 if (s >= 58) return 'BC (2.50)';
                 if (s >= 50) return 'C (2.00)';
                 return 'D (1.00)';
             }
         }">
        
        <!-- Top Navigation -->
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('dosen.logbook', $token) }}" 
               class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Validasi Logbook Mingguan</span>
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ route('surat.tugas', $token) }}" 
                   class="px-3.5 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                    📄 Surat Tugas Resmi
                </a>
                @if ($evaluation && $evaluation->status === \App\Models\InternshipFinalEvaluation::STATUS_FINALIZED)
                    <a href="{{ route('transkrip.resmi', $token) }}" 
                       class="px-3.5 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition">
                        🎓 Buka Transkrip 20 SKS Sah
                    </a>
                @endif
            </div>
        </div>

        <!-- Header Card -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-2 flex-wrap mb-2">
                    <span class="px-2.5 py-0.5 rounded-full text-3xs font-extrabold bg-blue-50 text-[#0066CC] border border-blue-200 uppercase tracking-wider">
                        GATE 05: CLOSING THE LOOP
                    </span>
                    <span class="text-3xs bg-emerald-100 text-emerald-800 font-extrabold px-2.5 py-0.5 rounded-full border border-emerald-200">
                        @if (($metrics['approved_hours'] ?? 0) >= 960)
                            960 Jam Kerja Industri Selesai
                        @else
                            {{ $metrics['approved_hours'] ?? 320 }} / 960 Jam Terverifikasi ({{ $metrics['progress_percentage'] ?? 33.3 }}%)
                        @endif
                    </span>
                    <span class="text-3xs bg-indigo-100 text-indigo-800 font-extrabold px-2.5 py-0.5 rounded-full border border-indigo-200">
                        Ekuivalensi 20 SKS Resmi
                    </span>
                </div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                    Pengesahan Sidang &amp; Konversi Transkrip 20 SKS MBKM
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Mahasiswa: <strong class="text-slate-800">{{ $application->user->name }}</strong> ({{ $application->user->studentProfile?->nim ?? '13521001' }}) &bull; 
                    Mitra: <strong class="text-slate-800">{{ $application->opportunity->company->name }}</strong> &bull; 
                    Fakultas: <strong class="text-slate-800">{{ $application->user->studentProfile?->program?->institution?->official_seal_text ?? 'STEI ITB' }}</strong>
                </p>
            </div>

            <!-- Live Final Preview Widget -->
            <div class="p-4 rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-800 text-white flex items-center gap-4 shrink-0 shadow-lg shadow-emerald-600/20">
                <div class="text-right">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-200 block">Proyeksi Nilai Akhir (NA)</span>
                    <span class="text-xs text-emerald-100 font-mono" x-text="gradeLetter">A (4.00)</span>
                </div>
                <div class="text-3xl font-black font-mono" x-text="compositeScore">93.2</div>
            </div>
        </div>

        <!-- Ringkasan Nilai Mentor Industri (Bobot 60%) -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-blue-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-blue-900 bg-blue-100 px-2 py-0.5 rounded">
                        HASIL PENILAIAN MENTOR INDUSTRI (BOBOT 60%)
                    </span>
                    <h2 class="text-base font-extrabold text-slate-900 mt-1">
                        Diverifikasi oleh {{ $evaluation?->mentor?->name ?? 'Mentor Lapangan PT Telekomunikasi Selular' }}
                    </h2>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-500">Skor Komposit Mentor (NM):</span>
                    <span class="text-xl font-black font-mono text-[#0066CC]">{{ number_format($evaluation?->mentor_score ?? 92.5, 1) }}/100</span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-[10px] text-slate-400 font-bold block">1. Kemampuan Teknis (35%)</span>
                    <span class="text-base font-bold text-slate-800 font-mono">{{ number_format($evaluation?->mentor_technical_score ?? 92, 1) }}</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-[10px] text-slate-400 font-bold block">2. Problem Solving (25%)</span>
                    <span class="text-base font-bold text-slate-800 font-mono">{{ number_format($evaluation?->mentor_problem_solving_score ?? 90, 1) }}</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-[10px] text-slate-400 font-bold block">3. Disiplin Kerja (20%)</span>
                    <span class="text-base font-bold text-slate-800 font-mono">{{ number_format($evaluation?->mentor_discipline_score ?? 95, 1) }}</span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-[10px] text-slate-400 font-bold block">4. Komunikasi Tim (20%)</span>
                    <span class="text-base font-bold text-slate-800 font-mono">{{ number_format($evaluation?->mentor_communication_score ?? 94, 1) }}</span>
                </div>
            </div>

            @if ($evaluation && $evaluation->mentor_return_offer)
                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center gap-2">
                    <span class="text-emerald-600 text-sm">⭐</span>
                    <span>Mentor Industri secara resmi memberikan <strong>Golden Ticket (Rekomendasi Rekrutmen Tetap)</strong> kepada mahasiswa ini.</span>
                </div>
            @endif

            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                <span class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Catatan Kualitatif Mentor:</span>
                <p class="text-slate-700 italic">"{{ $evaluation?->mentor_notes ?? 'Mahasiswa menunjukkan kapabilitas teknis yang prima dan mampu beradaptasi cepat dengan tim engineering skala enterprise.' }}"</p>
            </div>
        </div>

        <!-- Form Penilaian Akademik Dosen Pembimbing (Bobot 40%) -->
        <form action="{{ route('dosen.evaluasi.finalize', $token) }}" method="POST" class="space-y-6">
            @csrf

            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-purple-900 bg-purple-100 px-2 py-0.5 rounded">
                        PENILAIAN AKADEMIK DOSEN PEMBIMBING (BOBOT 40%)
                    </span>
                    <h2 class="text-base font-extrabold text-slate-900 mt-1">Rubrik Validasi Capaian Pembelajaran Lulusan (CPL) STEI ITB</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Tinjau laporan akhir komprehensif, capaian matakuliah MBKM, dan kedisiplinan catatan 960 jam pada logbook.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Dimensi Dosen 1: Laporan Akhir (40%) -->
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-extrabold text-slate-900">
                                1. Laporan Komprehensif (40%)
                            </label>
                            <span class="text-sm font-black font-mono text-purple-700" x-text="rep + '/100'"></span>
                        </div>
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            Kedalaman analisis arsitektur, metodologi rekayasa, dan dokumentasi luaran proyek magang.
                        </p>
                        <input type="range" name="supervisor_report_score" min="60" max="100" step="0.5" 
                               x-model="rep"
                               class="w-full accent-purple-700 cursor-pointer">
                    </div>

                    <!-- Dimensi Dosen 2: CPL Prodi (35%) -->
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-extrabold text-slate-900">
                                2. Pemenuhan CPL Prodi (35%)
                            </label>
                            <span class="text-sm font-black font-mono text-purple-700" x-text="cpl + '/100'"></span>
                        </div>
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            Kesesuaian capaian kompetensi magang dengan 5 mata kuliah ekuivalensi kurikulum 20 SKS.
                        </p>
                        <input type="range" name="supervisor_cpl_score" min="60" max="100" step="0.5" 
                               x-model="cpl"
                               class="w-full accent-purple-700 cursor-pointer">
                    </div>

                    <!-- Dimensi Dosen 3: Integritas Logbook 960 Jam (25%) -->
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-extrabold text-slate-900">
                                3. Integritas Logbook (25%)
                            </label>
                            <span class="text-sm font-black font-mono text-purple-700" x-text="log + '/100'"></span>
                        </div>
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            Kelengkapan 24 minggu catatan jam kerja riil bersertifikasi tanda tangan mentor industri.
                        </p>
                        <input type="range" name="supervisor_logbook_score" min="60" max="100" step="0.5" 
                               x-model="log"
                               class="w-full accent-purple-700 cursor-pointer">
                    </div>
                </div>

                <!-- Catatan Dosen Pembimbing -->
                <div class="space-y-2">
                    <label class="text-xs font-extrabold text-slate-900 block">
                        Catatan Pengesahan Dosen Pembimbing untuk Berkas Transkrip Resmi (Wajib Minimal 20 Karakter)
                    </label>
                    <textarea name="supervisor_notes" rows="4" required
                              class="w-full p-4 rounded-2xl border border-slate-300 focus:border-purple-600 focus:ring-2 focus:ring-purple-100 text-xs text-slate-800 leading-relaxed placeholder-slate-400"
                              placeholder="Contoh: Laporan akhir dan seluruh luaran rekayasa perangkat lunak telah diuji dan memenuhi seluruh Capaian Pembelajaran Lulusan (CPL) Program Studi Teknik Informatika STEI ITB. Seluruh 20 SKS disahkan dengan predikat Sangat Memuaskan.">{{ old('supervisor_notes', $evaluation?->supervisor_notes ?? 'Laporan akhir komprehensif telah diuji dalam kolokium magang mandiri dan memenuhi standar CPL Teknik Informatika STEI ITB. Seluruh pemenuhan 960 jam kerja disahkan untuk konversi 20 SKS penuh.') }}</textarea>
                </div>

                <!-- Preview 5 Matakuliah Ekuivalensi 20 SKS -->
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">
                            Paket Ekuivalensi 20 SKS Resmi (Permendikbud No. 3/2020)
                        </h3>
                        <span class="text-xs font-bold text-[#0066CC]">Total: 20 SKS Penuh</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        <div class="p-2.5 rounded-xl bg-white border border-slate-200 flex justify-between items-center">
                            <div>
                                <span class="font-mono font-bold text-slate-900">IF4091</span>
                                <span class="text-slate-600 block text-[11px]">Proyek RPL Industri</span>
                            </div>
                            <span class="font-bold text-[#0066CC]">6 SKS</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-white border border-slate-200 flex justify-between items-center">
                            <div>
                                <span class="font-mono font-bold text-slate-900">IF4092</span>
                                <span class="text-slate-600 block text-[11px]">Praktik Rekayasa Cloud</span>
                            </div>
                            <span class="font-bold text-[#0066CC]">4 SKS</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-white border border-slate-200 flex justify-between items-center">
                            <div>
                                <span class="font-mono font-bold text-slate-900">IF4093</span>
                                <span class="text-slate-600 block text-[11px]">Komunikasi Profesional &amp; Etika</span>
                            </div>
                            <span class="font-bold text-[#0066CC]">3 SKS</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-white border border-slate-200 flex justify-between items-center">
                            <div>
                                <span class="font-mono font-bold text-slate-900">IF4094</span>
                                <span class="text-slate-600 block text-[11px]">Kapita Selekta Industri TI</span>
                            </div>
                            <span class="font-bold text-[#0066CC]">4 SKS</span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-white border border-slate-200 flex justify-between items-center sm:col-span-2">
                            <div>
                                <span class="font-mono font-bold text-slate-900">IF4095</span>
                                <span class="text-slate-600 block text-[11px]">Kolokium &amp; Luaran Magang Mandiri</span>
                            </div>
                            <span class="font-bold text-[#0066CC]">3 SKS</span>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-4 border-t border-slate-200 flex items-center justify-between gap-4 flex-wrap">
                    <div class="text-xs text-slate-500">
                        Dosen Penguji: <strong class="text-slate-800">{{ $application->supervisor?->name ?? 'Dr. Ir. Arry Akhmad Arman, M.T.' }}</strong> (STEI ITB)
                    </div>
                    <button type="submit" 
                            class="px-6 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-md shadow-emerald-600/20 transition flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Sahkan Nilai Komposit &amp; Terbitkan Transkrip 20 SKS Resmi (Segel SHA-256)</span>
                    </button>
                </div>
            </div>
        </form>

    </div>
</x-app-layout>
