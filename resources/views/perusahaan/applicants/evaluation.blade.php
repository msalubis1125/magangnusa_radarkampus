<x-app-layout title="Evaluasi Kinerja 360° Magang — {{ $application->user->name }}">
    <div class="py-8 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8" 
         x-data="{
             tech: {{ old('mentor_technical_score', $evaluation?->mentor_technical_score ?? 92) }},
             problem: {{ old('mentor_problem_solving_score', $evaluation?->mentor_problem_solving_score ?? 90) }},
             disc: {{ old('mentor_discipline_score', $evaluation?->mentor_discipline_score ?? 95) }},
             comm: {{ old('mentor_communication_score', $evaluation?->mentor_communication_score ?? 94) }},
             returnOffer: {{ old('mentor_return_offer', ($evaluation?->mentor_return_offer ?? false) ? 'true' : 'false') }},
             get mentorScore() {
                 return ((this.tech * 0.35) + (this.problem * 0.25) + (this.disc * 0.20) + (this.comm * 0.20)).toFixed(1);
             }
         }">
        
        <!-- Breadcrumb & Back -->
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('perusahaan.pelamar.index') }}" 
               class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>&larr; Kembali ke Daftar Pelamar</span>
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ route('perusahaan.pelamar.logbook', $application->id) }}" 
                   class="px-3.5 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                    📅 Buka Logbook 960 Jam
                </a>
                @if ($application->finalEvaluation && $application->finalEvaluation->status === \App\Models\InternshipFinalEvaluation::STATUS_FINALIZED)
                    <a href="{{ route('transkrip.resmi', $application->verification_token) }}" 
                       class="px-3.5 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition">
                        🎓 Lihat Transkrip 20 SKS Sah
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
                        {{ $metrics['approved_hours'] }}/960 Jam Tervalidasi
                    </span>
                    @if ($evaluation && $evaluation->mentor_submitted_at)
                        <span class="text-3xs bg-purple-100 text-purple-800 font-extrabold px-2.5 py-0.5 rounded-full border border-purple-200">
                            Evaluasi Mentor Tersimpan
                        </span>
                    @endif
                </div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                    Evaluasi Kinerja Akhir 360° Mahasiswa
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Kandidat: <strong class="text-slate-800">{{ $application->user->name }}</strong> ({{ $application->user->studentProfile?->nim ?? 'NIM' }}) &bull; 
                    Posisi: <strong class="text-slate-800">{{ $application->opportunity->title }}</strong> &bull; 
                    Kampus: <strong class="text-slate-800">{{ $application->user->studentProfile?->program?->institution?->name ?? 'ITB' }}</strong>
                </p>
            </div>

            <!-- Live Composite Preview Badge -->
            <div class="p-4 rounded-2xl bg-gradient-to-br from-[#0066CC] to-[#004C99] text-white flex items-center gap-4 shrink-0 shadow-lg shadow-blue-500/20">
                <div class="text-right">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-blue-200 block">Nilai Mentor (NM)</span>
                    <span class="text-xs text-blue-100">Bobot 60% Nasional</span>
                </div>
                <div class="text-3xl font-black font-mono" x-text="mentorScore">92.0</div>
            </div>
        </div>

        @if (session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Form Evaluasi 360 Derajat -->
        <form action="{{ route('perusahaan.pelamar.evaluasi.store', $application->id) }}" method="POST" class="space-y-6">
            @csrf

            <!-- Rubrik 4 Dimensi Kinerja -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Rubrik Kompetensi Industri (Standar MBKM Riset &amp; Industri)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Masukkan skor (skala 0 - 100) untuk setiap dimensi kompetensi kerja nyata mahasiswa selama masa magang.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Dimensi 1: Kemampuan Teknis (35%) -->
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-extrabold text-slate-900">
                                1. Kemampuan Teknis &amp; Kualitas Kode / Deliverable (Bobot 35%)
                            </label>
                            <span class="text-sm font-black font-mono text-[#0066CC]" x-text="tech + '/100'"></span>
                        </div>
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            Penguasaan stack teknologi (Laravel, API, Clean Architecture), ketahanan kode, dan ketepatan penyelesaian sprint.
                        </p>
                        <input type="range" name="mentor_technical_score" min="50" max="100" step="0.5" 
                               x-model="tech"
                               class="w-full accent-[#0066CC] cursor-pointer">
                        <div class="flex justify-between text-[10px] text-slate-400 font-mono">
                            <span>50 (Cukup)</span>
                            <span>75 (Baik)</span>
                            <span>90+ (Istimewa)</span>
                        </div>
                    </div>

                    <!-- Dimensi 2: Problem Solving (25%) -->
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-extrabold text-slate-900">
                                2. Pemecahan Masalah &amp; Inisiatif Lapangan (Bobot 25%)
                            </label>
                            <span class="text-sm font-black font-mono text-[#0066CC]" x-text="problem + '/100'"></span>
                        </div>
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            Kreativitas mencari solusi saat menemukan kendala arsitektural, proaktif bertanya, dan kemampuan problem framing.
                        </p>
                        <input type="range" name="mentor_problem_solving_score" min="50" max="100" step="0.5" 
                               x-model="problem"
                               class="w-full accent-[#0066CC] cursor-pointer">
                        <div class="flex justify-between text-[10px] text-slate-400 font-mono">
                            <span>50 (Cukup)</span>
                            <span>75 (Baik)</span>
                            <span>90+ (Istimewa)</span>
                        </div>
                    </div>

                    <!-- Dimensi 3: Disiplin & Integritas (20%) -->
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-extrabold text-slate-900">
                                3. Disiplin, Kehadiran, &amp; Integritas Kerja (Bobot 20%)
                            </label>
                            <span class="text-sm font-black font-mono text-[#0066CC]" x-text="disc + '/100'"></span>
                        </div>
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            Ketepatan waktu kehadiran kerja, kejujuran pencatatan jam logbook 960 jam, dan ketaatan pada SOP kerahasiaan mitra.
                        </p>
                        <input type="range" name="mentor_discipline_score" min="50" max="100" step="0.5" 
                               x-model="disc"
                               class="w-full accent-[#0066CC] cursor-pointer">
                        <div class="flex justify-between text-[10px] text-slate-400 font-mono">
                            <span>50 (Cukup)</span>
                            <span>75 (Baik)</span>
                            <span>90+ (Istimewa)</span>
                        </div>
                    </div>

                    <!-- Dimensi 4: Komunikasi & Kolaborasi Tim (20%) -->
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-extrabold text-slate-900">
                                4. Komunikasi &amp; Kolaborasi Tim Industri (Bobot 20%)
                            </label>
                            <span class="text-sm font-black font-mono text-[#0066CC]" x-text="comm + '/100'"></span>
                        </div>
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            Kelancaran berkomunikasi dalam standup meeting, menerima masukan code review secara terbuka, dan kerja sama lintas tim.
                        </p>
                        <input type="range" name="mentor_communication_score" min="50" max="100" step="0.5" 
                               x-model="comm"
                               class="w-full accent-[#0066CC] cursor-pointer">
                        <div class="flex justify-between text-[10px] text-slate-400 font-mono">
                            <span>50 (Cukup)</span>
                            <span>75 (Baik)</span>
                            <span>90+ (Istimewa)</span>
                        </div>
                    </div>
                </div>

                <!-- Golden Ticket / Return Offer Toggle -->
                <div class="p-5 rounded-2xl border-2 border-dashed border-emerald-300 bg-emerald-50/60 flex items-start gap-4">
                    <input type="checkbox" name="mentor_return_offer" id="mentor_return_offer" value="1"
                           x-model="returnOffer"
                           class="w-5 h-5 rounded text-emerald-600 focus:ring-emerald-500 mt-0.5 cursor-pointer">
                    <label for="mentor_return_offer" class="text-xs cursor-pointer">
                        <strong class="text-emerald-950 font-extrabold block text-sm">
                            ⭐ Berikan Rekomendasi Tawaran Rekrutmen Tetap (Golden Ticket / Full-Time Return Offer)
                        </strong>
                        <span class="text-emerald-800 leading-relaxed block mt-1">
                            Centang opsi ini jika perusahaan Anda berniat menawarkan kontrak kerja langsung atau fast-track hiring kepada mahasiswa ini setelah kelulusan sarjana. Rekomendasi ini akan dicantumkan secara resmi pada Transkrip MBKM dan portofolio nasional.
                        </span>
                    </label>
                </div>

                <!-- Catatan Evaluasi Kualitatif Mentor -->
                <div class="space-y-2">
                    <label class="text-xs font-extrabold text-slate-900 block">
                        Ulasan Kualitatif &amp; Catatan Mentor untuk Transkrip Resmi (Wajib Minimal 20 Karakter)
                    </label>
                    <textarea name="mentor_notes" rows="4" required
                              class="w-full p-4 rounded-2xl border border-slate-300 focus:border-[#0066CC] focus:ring-2 focus:ring-blue-100 text-xs text-slate-800 leading-relaxed placeholder-slate-400"
                              placeholder="Contoh: Mahasiswa menunjukkan kemampuan teknis backend yang sangat handal. Berhasil merilis 3 modul produksi microservices secara on-schedule dengan standar keamanan data yang tinggi. Sangat direkomendasikan untuk bergabung sebagai Junior Software Engineer.">{{ old('mentor_notes', $evaluation?->mentor_notes ?? 'Mahasiswa menunjukkan dedikasi tinggi, kemampuan arsitektur backend yang solid, dan integritas kerja prima sepanjang 24 minggu magang industri.') }}</textarea>
                </div>

                <!-- Action Button -->
                <div class="pt-4 border-t border-slate-200 flex items-center justify-between gap-4 flex-wrap">
                    <div class="text-xs text-slate-500">
                        Penilai: <strong class="text-slate-800">{{ auth()->user()->name }}</strong> (Mentor Perusahaan)
                    </div>
                    <button type="submit" 
                            class="px-6 py-3 rounded-2xl bg-[#0066CC] hover:bg-[#0052A3] text-white font-extrabold text-xs shadow-md shadow-blue-600/20 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Sahkan Evaluasi 360° Mentor &amp; Teruskan ke Dosen STEI ITB</span>
                    </button>
                </div>
            </div>
        </form>

    </div>
</x-app-layout>
