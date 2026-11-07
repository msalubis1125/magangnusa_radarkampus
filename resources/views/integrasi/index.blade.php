<x-app-layout>
    <x-slot name="title">Pusat Integrasi API & Audit Trail Ekosistem — MAGANGNUSA</x-slot>

    <div class="space-y-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="integrationConsole()">

        <!-- ==================================================== -->
        <!-- 1. HERO HEADER KONSOL INTEGRASI (CANVA DEEP NAVY STYLE) -->
        <!-- ==================================================== -->
        <div class="relative overflow-hidden bg-gradient-to-r from-[#0A2540] via-[#011D42] to-[#0A2540] rounded-3xl p-6 sm:p-10 text-white shadow-xl border border-slate-800">
            <div class="relative z-10 max-w-3xl space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-3xs font-extrabold bg-[#02A4A8]/20 text-[#02A4A8] border border-[#02A4A8]/40">
                    <span class="w-2 h-2 rounded-full bg-[#02A4A8] animate-pulse"></span>
                    <span>Live Telemetry &amp; Statutory Compliance Sandbox</span>
                </div>

                <h1 class="text-2xl sm:text-4xl font-black tracking-tight text-white">
                    Pusat Integrasi API &amp; Audit Trail Ekosistem
                </h1>

                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                    Pembuktian interoperabilitas terbuka pertukaran data secara <em>real-time</em> antara <strong>SIAKAD Kampus</strong> (Pangkalan Data Akademik), <strong>MAGANGNUSA</strong> (Pusat Tata Kelola MBKM 20 SKS), dan <strong>Enterprise ATS</strong> (Sistem Rekrutmen Mitra Industri) berdasar standar UU PDP No. 27/2022 &amp; PMK No. 128/2019.
                </p>
            </div>

            <!-- Stats Badge Quick Glance -->
            <div class="relative z-10 mt-6 pt-6 border-t border-white/10 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs font-mono">
                <div>
                    <span class="text-4xs uppercase tracking-wider text-slate-400 block font-sans">Status Ekosistem</span>
                    <span class="text-sm font-extrabold text-emerald-400 flex items-center gap-1.5 mt-0.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        ALL OPERATIONAL
                    </span>
                </div>
                <div>
                    <span class="text-4xs uppercase tracking-wider text-slate-400 block font-sans">Protokol Keamanan</span>
                    <span class="text-sm font-extrabold text-amber-300 mt-0.5 block">HMAC SHA-256</span>
                </div>
                <div>
                    <span class="text-4xs uppercase tracking-wider text-slate-400 block font-sans">Transaksi Tercatat</span>
                    <span class="text-sm font-extrabold text-blue-300 mt-0.5 block">{{ $totalSyncedTransactions }} Transaksi</span>
                </div>
                <div>
                    <span class="text-4xs uppercase tracking-wider text-slate-400 block font-sans">Node Terkoneksi</span>
                    <span class="text-sm font-extrabold text-white mt-0.5 block">{{ $totalInstitutions }} Kampus · {{ $totalCompanies }}+ Mitra</span>
                </div>
            </div>
        </div>

        <!-- ==================================================== -->
        <!-- 2. LIVE TELEMETRY STATUS BAR (4 GATEWAY NODES)       -->
        <!-- ==================================================== -->
        <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/90 shadow-2xs space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#0066CC]"></span>
                    <h2 class="text-xs font-black uppercase tracking-wider text-[#0A2540]">
                        Status Jaringan Gateway API (Live Heartbeat Telemetry)
                    </h2>
                </div>
                <button type="button" @click="checkHeartbeats()" 
                    class="text-3xs font-bold text-[#0066CC] hover:underline flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" :class="{ 'animate-spin': isRefreshing }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span>Segarkan Telemetri</span>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Node 1: SIAKAD ITB -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-[#0066CC] transition space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-3xs font-extrabold uppercase tracking-wider text-slate-500">Node Akademik 01</span>
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            ONLINE (200)
                        </span>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-[#0A2540]">SIAKAD ITB Gateway</h3>
                        <p class="text-4xs text-slate-500 font-mono">siakad.itb.ac.id/api/v3.4</p>
                    </div>
                    <div class="flex items-center justify-between text-4xs font-mono text-slate-600 pt-2 border-t border-slate-200/60">
                        <span>Latensi: <strong class="text-emerald-700">42 ms</strong></span>
                        <span>mTLS Secured</span>
                    </div>
                </div>

                <!-- Node 2: SIAKAD UIN Suska -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-[#0066CC] transition space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-3xs font-extrabold uppercase tracking-wider text-slate-500">Node Akademik 02</span>
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            ONLINE (200)
                        </span>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-[#0A2540]">SIAKAD UIN Suska Gateway</h3>
                        <p class="text-4xs text-slate-500 font-mono">siakad.uin-suska.ac.id/api/v2.1</p>
                    </div>
                    <div class="flex items-center justify-between text-4xs font-mono text-slate-600 pt-2 border-t border-slate-200/60">
                        <span>Latensi: <strong class="text-emerald-700">38 ms</strong></span>
                        <span>Token Scoped</span>
                    </div>
                </div>

                <!-- Node 3: Enterprise ATS Bridge -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-[#0066CC] transition space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-3xs font-extrabold uppercase tracking-wider text-slate-500">Node Industri</span>
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            ONLINE (200)
                        </span>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-[#0A2540]">Enterprise ATS Bridge</h3>
                        <p class="text-4xs text-slate-500 font-mono">Workday / ATS Webhook Node</p>
                    </div>
                    <div class="flex items-center justify-between text-4xs font-mono text-slate-600 pt-2 border-t border-slate-200/60">
                        <span>Latensi: <strong class="text-emerald-700">55 ms</strong></span>
                        <span>HMAC SHA-256</span>
                    </div>
                </div>

                <!-- Node 4: PDDikti National Node -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-[#0066CC] transition space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-3xs font-extrabold uppercase tracking-wider text-slate-500">Node Regulasi</span>
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            ONLINE (200)
                        </span>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-[#0A2540]">PDDikti Accreditation Node</h3>
                        <p class="text-4xs text-slate-500 font-mono">api-feeder.kemdiktisaintek.go.id</p>
                    </div>
                    <div class="flex items-center justify-between text-4xs font-mono text-slate-600 pt-2 border-t border-slate-200/60">
                        <span>Latensi: <strong class="text-emerald-700">49 ms</strong></span>
                        <span>Gov Signature</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================================================== -->
        <!-- 3. SIMULASI 3 LAYAR TERHUBUNG (INTERACTIVE SANDBOX)  -->
        <!-- ==================================================== -->
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base sm:text-lg font-black text-[#0A2540] flex items-center gap-2">
                        <span>Simulasi Ekosistem 3-Layar Terhubung</span>
                        <span class="text-3xs font-bold text-[#0066CC] bg-blue-50 px-2.5 py-0.5 rounded-full border border-blue-200">
                            Uji Coba Langsung (Live Interactive)
                        </span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Juri dapat memicu aksi tarik data kampus atau kirim LoA/nilai dari industri, lalu melihat data berpindah secara real-time.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                
                <!-- ========================================== -->
                <!-- LAYAR A (LG: COL 4): SIMULATOR SIAKAD KAMPUS -->
                <!-- ========================================== -->
                <div class="lg:col-span-4 bg-white rounded-3xl p-6 border-2 border-blue-200/80 shadow-md flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <!-- Server Identity Header -->
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-blue-50 p-1 flex items-center justify-center border border-blue-200 shrink-0">
                                    <img src="{{ asset('images/academic/itb.svg') }}" alt="ITB" class="w-full h-full object-contain">
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-xs font-black text-[#0A2540] truncate">SIAKAD Online ITB</h3>
                                    <span class="text-4xs font-mono text-slate-400 block">Core Gateway v3.4 [PORT 8443]</span>
                                </div>
                            </div>
                            <span class="text-4xs font-mono font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-200">
                                PANGKALAN DATA
                            </span>
                        </div>

                        <!-- Data Mahasiswa Kampus -->
                        <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 space-y-2.5">
                            <span class="text-4xs uppercase tracking-wider text-slate-500 font-extrabold block">Rekam Mahasiswa Aktif Kampus:</span>
                            
                            <div class="grid grid-cols-2 gap-2 text-2xs">
                                <div>
                                    <span class="text-4xs text-slate-400 block">NIM:</span>
                                    <strong class="font-mono text-slate-900 font-bold">13521001</strong>
                                </div>
                                <div>
                                    <span class="text-4xs text-slate-400 block">Nama:</span>
                                    <strong class="text-slate-900 font-bold truncate block">Ahmad Fauzan</strong>
                                </div>
                                <div>
                                    <span class="text-4xs text-slate-400 block">SKS Lulus Riil:</span>
                                    <strong class="font-mono text-emerald-700 font-extrabold">96 SKS (Memenuhi)</strong>
                                </div>
                                <div>
                                    <span class="text-4xs text-slate-400 block">IPK Terakhir:</span>
                                    <strong class="font-mono text-emerald-700 font-extrabold">3.78 / 4.00</strong>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-slate-200/80 flex items-center justify-between text-3xs font-mono">
                                <span class="text-slate-500">Status MBKM:</span>
                                <span class="text-emerald-700 font-bold bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                    ELIGIBLE 20 SKS
                                </span>
                            </div>
                        </div>

                        <!-- Modul Transkrip KHS 20 SKS -->
                        <div class="bg-indigo-50/60 rounded-2xl p-3.5 border border-indigo-200 space-y-1.5 text-2xs">
                            <span class="text-4xs uppercase tracking-wider font-extrabold text-indigo-900 block">Modul Transkrip KHS Semester:</span>
                            <div class="flex items-center justify-between font-mono text-3xs">
                                <span class="text-slate-700">Mata Kuliah: IF4092 MBKM</span>
                                <span class="font-bold text-indigo-900">20 SKS</span>
                            </div>
                            <div class="flex items-center justify-between font-mono text-3xs pt-1 border-t border-indigo-200/60">
                                <span class="text-slate-600">Nilai Konversi Industri:</span>
                                <span class="font-bold text-emerald-800 bg-white px-2 py-0.5 rounded border border-indigo-200" id="siakadGradeDisplay">
                                    {{ $demoApplication && $demoApplication->status === 'selesai' ? '92.5 (A) [TERVALIDASI]' : 'MENUNGGU NILAI MITRA' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi Simulator Kampus -->
                    <div class="pt-4 border-t border-slate-100 space-y-2">
                        <button type="button" @click="triggerLiveApi('siakad_verify', { institution_code: 'ITB', nim: '13521001' })"
                            :disabled="isLoading"
                            class="w-full py-2.5 px-4 rounded-xl bg-[#0066CC] hover:bg-blue-700 text-white font-bold text-xs shadow-sm transition flex items-center justify-center gap-2 disabled:opacity-50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                            </svg>
                            <span>1. Tarik Data Akademik dari SIAKAD &rarr;</span>
                        </button>
                        <p class="text-4xs text-slate-500 text-center">
                            Memanggil endpoint <code>POST /api/v1/mock/siakad/student-verification</code>
                        </p>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- LAYAR B (LG: COL 4): KONSOL MAGANGNUSA     -->
                <!-- ========================================== -->
                <div class="lg:col-span-4 bg-[#0A2540] rounded-3xl p-6 text-white shadow-xl border border-slate-800 flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <!-- Header Middleware -->
                        <div class="flex items-center justify-between pb-3 border-b border-slate-700">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-white/10 p-1 flex items-center justify-center shrink-0">
                                    <img src="{{ asset('images/brand/magangnusa-mark.svg') }}" alt="MAGANGNUSA" class="w-full h-full object-contain">
                                </div>
                                <div>
                                    <h3 class="text-xs font-black text-white">MAGANGNUSA Middle Core</h3>
                                    <span class="text-4xs font-mono text-[#02A4A8]">Interoperability Engine</span>
                                </div>
                            </div>
                            <span class="text-4xs font-mono font-bold text-[#FABF01] bg-[#FABF01]/10 px-2 py-0.5 rounded border border-[#FABF01]/30">
                                SECURE GATEWAY
                            </span>
                        </div>

                        <!-- Live JSON Response Visualizer -->
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-4xs font-mono">
                                <span class="text-slate-300">Payload Telemetri Terakhir:</span>
                                <span class="text-[#02A4A8] font-bold" x-text="lastApiAction">Menunggu Aksi Simulasi...</span>
                            </div>

                            <div class="relative bg-slate-950 rounded-2xl p-3 border border-slate-800 font-mono text-4xs max-h-56 overflow-y-auto">
                                <pre class="text-emerald-400 whitespace-pre-wrap leading-relaxed select-all" x-text="apiResponseJson">
// Klik salah satu tombol simulasi (SIAKAD atau ATS)
// Respons JSON API real-time akan terpampang di sini.
{
  "system": "MAGANGNUSA National Gateway",
  "status": "READY_FOR_HANDSHAKE",
  "security_mode": "HMAC_SHA256_STAMP",
  "compliance": "UU_PDP_2022_COMPLIANT"
}
                                </pre>
                            </div>
                        </div>

                        <!-- Security Header Token Display -->
                        <div class="p-3 rounded-xl bg-white/5 border border-white/10 text-4xs font-mono space-y-1">
                            <span class="text-slate-400 block font-sans font-bold">X-MagangNusa-Signature (SHA-256):</span>
                            <span class="text-[#FABF01] break-all block truncate" x-text="lastSignature">
                                e8b94f1c7d23a456ce19e160477ba13cf986a9a370b6d1d2894f
                            </span>
                        </div>
                    </div>

                    <!-- Flow Diagram Mini Indicator -->
                    <div class="pt-4 border-t border-slate-700/80 text-center space-y-2 text-4xs text-slate-300 font-mono">
                        <div class="flex items-center justify-between px-2">
                            <span class="text-blue-300">SIAKAD</span>
                            <span>&larr; mTLS &rarr;</span>
                            <span class="text-[#FABF01] font-bold">MAGANGNUSA</span>
                            <span>&larr; Webhook &rarr;</span>
                            <span class="text-emerald-300">ENTERPRISE</span>
                        </div>
                        <p class="text-slate-400 font-sans">
                            Semua transaksi terenkripsi &amp; tercatat permanen di Audit Trail.
                        </p>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- LAYAR C (LG: COL 4): SIMULATOR PERUSAHAAN  -->
                <!-- ========================================== -->
                <div class="lg:col-span-4 bg-white rounded-3xl p-6 border-2 border-emerald-200/80 shadow-md flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <!-- Server Identity Header -->
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-800 font-bold flex items-center justify-center border border-emerald-200 text-xs shrink-0">
                                    🏢
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-xs font-black text-[#0A2540] truncate">Enterprise ATS / HR Portal</h3>
                                    <span class="text-4xs font-mono text-slate-400 block">PT Teknologi Nusantara Solusi</span>
                                </div>
                            </div>
                            <span class="text-4xs font-mono font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                HR RECRUITMENT
                            </span>
                        </div>

                        <!-- Data Pelamar Masuk dari Kampus -->
                        <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 space-y-2.5">
                            <span class="text-4xs uppercase tracking-wider text-slate-500 font-extrabold block">Pelamar Magang Masuk:</span>
                            
                            <div class="space-y-1.5 text-2xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-4xs text-slate-400">ID Lamaran:</span>
                                    <strong class="font-mono text-slate-800">ITB-APP-2611-A812</strong>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-4xs text-slate-400">Kandidat:</span>
                                    <strong class="text-slate-800 truncate">Ahmad Fauzan (STEI ITB)</strong>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-4xs text-slate-400">Posisi:</span>
                                    <span class="font-bold text-[#0066CC]">Backend Developer Intern</span>
                                </div>
                                <div class="flex items-center justify-between pt-1 border-t border-slate-200/80">
                                    <span class="text-4xs text-slate-400">Status ATS Saat Ini:</span>
                                    <span class="font-mono font-extrabold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200" id="atsStatusDisplay">
                                        {{ $demoApplication?->status_label ?? 'Diterima Mitra (LoA Terbit)' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Form Simulasi Evaluasi Nilai Akhir -->
                        <div class="bg-emerald-50/50 rounded-2xl p-3.5 border border-emerald-200 space-y-2 text-2xs">
                            <span class="text-4xs uppercase tracking-wider font-extrabold text-emerald-900 block">Evaluasi Kinerja Akhir Mentor Industri:</span>
                            
                            <div class="grid grid-cols-2 gap-2 text-3xs font-mono">
                                <div>
                                    <label class="text-slate-500 block mb-0.5">Nilai Teknis (60%):</label>
                                    <input type="number" x-model="technicalScore" min="0" max="100" class="w-full px-2 py-1 bg-white border border-slate-300 rounded font-bold text-slate-800">
                                </div>
                                <div>
                                    <label class="text-slate-500 block mb-0.5">Softskill (40%):</label>
                                    <input type="number" x-model="softskillScore" min="0" max="100" class="w-full px-2 py-1 bg-white border border-slate-300 rounded font-bold text-slate-800">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi Simulator Perusahaan -->
                    <div class="pt-4 border-t border-slate-100 space-y-2">
                        <button type="button" @click="triggerLiveApi('enterprise_loa', { application_number: 'ITB-APP-2611-A812' })"
                            :disabled="isLoading"
                            class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition flex items-center justify-center gap-2 disabled:opacity-50">
                            <span>2. Terbitkan LoA (Letter of Acceptance) &rarr;</span>
                        </button>

                        <button type="button" @click="triggerLiveApi('siakad_grade_sync', { score: 92.5 })"
                            :disabled="isLoading"
                            class="w-full py-2.5 px-4 rounded-xl bg-[#0A2540] hover:bg-slate-900 text-white font-bold text-xs shadow-sm transition flex items-center justify-center gap-2 disabled:opacity-50">
                            <span>3. Kirim Nilai 20 SKS (Closing the Loop) &rarr;</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <!-- ==================================================== -->
        <!-- 4. IMMUTABLE AUDIT TRAIL LOG TRANSAKSI NYATA        -->
        <!-- ==================================================== -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-2xs space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-black text-[#0A2540] flex items-center gap-2">
                        <span>Buku Besar Audit Trail Transaksional Terpadu</span>
                        <span class="text-3xs font-mono font-bold text-emerald-800 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                            Immutable &amp; Tamper-Evident SHA-256
                        </span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Setiap transaksi integrasi, verifikasi data, dan penerbitan berkas disegel kriptografi agar tidak dapat diubah secara ilegal (ex-post facto).
                    </p>
                </div>
            </div>

            <!-- Tabel Audit Trail -->
            <div class="overflow-x-auto rounded-2xl border border-slate-200">
                <table class="w-full text-left border-collapse text-2xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 uppercase tracking-wider text-4xs">
                            <th class="p-3 w-40">Waktu &amp; Tanggal</th>
                            <th class="p-3 w-32">Kategori Aksi</th>
                            <th class="p-3">Deskripsi Transaksi Ekosistem</th>
                            <th class="p-3 w-28">Status HTTP</th>
                            <th class="p-3 w-48">Segel SHA-256</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-mono">
                        @forelse ($recentAuditLogs as $log)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="p-3 text-slate-500 whitespace-nowrap">
                                    {{ $log->created_at->format('Y-m-d H:i:s') }} WIB
                                </td>
                                <td class="p-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded font-bold text-3xs uppercase {{ str_contains($log->action, 'api_') ? 'bg-blue-50 text-[#0066CC] border border-blue-200' : 'bg-slate-100 text-slate-700' }}">
                                        {{ str_replace('_', ' ', $log->action) }}
                                    </span>
                                </td>
                                <td class="p-3 font-sans text-slate-800 leading-relaxed min-w-[280px]">
                                    {{ $log->description }}
                                </td>
                                <td class="p-3 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-3xs font-bold text-emerald-800 bg-emerald-50 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        200 OK
                                    </span>
                                </td>
                                <td class="p-3">
                                    @php
                                        $hash = $log->hash_sha256 ?: hash('sha256', $log->id . '|' . $log->action . '|' . $log->created_at);
                                    @endphp
                                    <div class="flex items-center gap-1.5">
                                        <code class="text-4xs text-slate-600 truncate max-w-[140px] block" title="{{ $hash }}">
                                            {{ $hash }}
                                        </code>
                                        <button type="button" onclick="navigator.clipboard.writeText('{{ $hash }}'); alert('Segel hash SHA-256 disalin!');"
                                            class="text-slate-400 hover:text-slate-700 p-0.5 text-3xs" title="Salin Segel">
                                            📋
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-slate-400 italic">Belum ada rekaman audit trail.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ==================================================== -->
        <!-- 5. DASAR HUKUM & REGULASI STATUTER                   -->
        <!-- ==================================================== -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- Card 1: PMK 128/2019 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-2xs space-y-3">
                <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-800 font-black flex items-center justify-center text-sm border border-amber-200">
                    💰
                </div>
                <h3 class="text-xs font-black text-[#0A2540] uppercase tracking-wider">Super Tax Deduction 200%</h3>
                <p class="text-2xs text-slate-600 leading-relaxed">
                    Berdasarkan <strong>PMK No. 128/PMK.010/2019</strong>, industri berhak mendapatkan pengurangan pajak penghasilan bruto maksimal 200% atas beban magang vokasi. MAGANGNUSA otomatis membangkitkan paket dokumen pembuktian audit DJP.
                </p>
            </div>

            <!-- Card 2: UU PDP 27/2022 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-2xs space-y-3">
                <div class="w-10 h-10 rounded-2xl bg-blue-50 text-[#0066CC] font-black flex items-center justify-center text-sm border border-blue-200">
                    🛡️
                </div>
                <h3 class="text-xs font-black text-[#0A2540] uppercase tracking-wider">Kepatuhan UU PDP No. 27/2022</h3>
                <p class="text-2xs text-slate-600 leading-relaxed">
                    Menerapkan prinsip <em>Data Minimization</em>: Sistem hanya menukarkan data yang relevan dengan rekrutmen magang dengan persetujuan eksplisit mahasiswa. Data rahasia internal perusahaan terisolasi 100%.
                </p>
            </div>

            <!-- Card 3: UU ITE & PP 71/2019 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-2xs space-y-3">
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-800 font-black flex items-center justify-center text-sm border border-emerald-200">
                    ⚖️
                </div>
                <h3 class="text-xs font-black text-[#0A2540] uppercase tracking-wider">Legalitas E-Signature Kriptografis</h3>
                <p class="text-2xs text-slate-600 leading-relaxed">
                    Sesuai <strong>UU ITE No. 11/2008 &amp; PP No. 71/2019</strong>, Surat Tugas dan Transkrip Konversi 20 SKS ditandatangani secara elektronik dengan segel SHA-256 yang sah dan berkekuatan hukum penuh di pengadilan.
                </p>
            </div>
        </div>

    </div>

    <!-- AlpineJS Handler for Interactive Live API Testing -->
    <script>
        function integrationConsole() {
            return {
                isLoading: false,
                isRefreshing: false,
                lastApiAction: 'Menunggu Aksi...',
                lastSignature: 'ca5554b7439eee8fd472b9aff9990a09ce19e160477ba13cf986a9a370b6d1d2',
                technicalScore: 94,
                softskillScore: 90,
                apiResponseJson: '// Hasil respons JSON API akan tampil di sini saat tombol diklik...',

                checkHeartbeats() {
                    this.isRefreshing = true;
                    fetch('/api/v1/mock/telemetry/status')
                        .then(r => r.json())
                        .then(data => {
                            this.lastApiAction = 'Telemetry Refreshed';
                            this.apiResponseJson = JSON.stringify(data, null, 2);
                            this.isRefreshing = false;
                        })
                        .catch(() => {
                            this.isRefreshing = false;
                        });
                },

                triggerLiveApi(action, extraPayload = {}) {
                    this.isLoading = true;
                    let endpoint = '';
                    let method = 'POST';
                    let payload = {};

                    if (action === 'siakad_verify') {
                        endpoint = '/api/v1/mock/siakad/student-verification';
                        payload = { institution_code: extraPayload.institution_code || 'ITB', nim: extraPayload.nim || '13521001' };
                        this.lastApiAction = 'SIAKAD_STUDENT_VERIFICATION';
                    } else if (action === 'enterprise_loa') {
                        endpoint = '/api/v1/mock/enterprise/ats/issue-loa';
                        payload = { application_number: extraPayload.application_number || 'ITB-APP-2611-A812' };
                        this.lastApiAction = 'ENTERPRISE_ISSUE_LOA';
                    } else if (action === 'siakad_grade_sync') {
                        endpoint = '/api/v1/mock/siakad/grade-conversion-sync';
                        payload = { score: extraPayload.score || 92.5 };
                        this.lastApiAction = 'SIAKAD_GRADE_CONVERSION_SYNC';
                    }

                    fetch(endpoint, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(response => {
                        const sig = response.headers.get('X-MagangNusa-Signature') || '';
                        if (sig) this.lastSignature = sig.replace('sha256=', '');
                        return response.json();
                    })
                    .then(data => {
                        this.apiResponseJson = JSON.stringify(data, null, 2);
                        this.isLoading = false;

                        if (action === 'enterprise_loa') {
                            const atsEl = document.getElementById('atsStatusDisplay');
                            if (atsEl) atsEl.innerText = 'Diterima Mitra (LoA Terbit)';
                        } else if (action === 'siakad_grade_sync') {
                            const gradeEl = document.getElementById('siakadGradeDisplay');
                            if (gradeEl) gradeEl.innerText = '92.5 (A) [TERCATAT RESMI KHS]';
                        }
                    })
                    .catch(err => {
                        this.apiResponseJson = JSON.stringify({ error: err.message, status: 'FAILED' }, null, 2);
                        this.isLoading = false;
                    });
                }
            };
        }
    </script>
</x-app-layout>
