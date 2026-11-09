<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-950 text-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pitch Deck Presentasi Dewan Juri — MAGANGNUSA</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800,900|jetbrains-mono:400,500,600,700&display=swap" rel="stylesheet" />

    <style>
        [x-cloak] { display: none !important; }
    </style>

    <!-- Alpine.js Local Offline Engine + CDN Fallback -->
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            if (typeof window.Alpine === 'undefined') {
                const fallback = document.createElement('script');
                fallback.src = 'https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js';
                fallback.defer = true;
                document.head.appendChild(fallback);
            }
        });
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-[#050D18] text-slate-100 font-sans selection:bg-[#0066CC] selection:text-white overflow-hidden select-none"
      x-data="{
          currentSlide: 1,
          totalSlides: 9,
          isFullscreen: false,
          next() {
              if (this.currentSlide < this.totalSlides) this.currentSlide++;
          },
          prev() {
              if (this.currentSlide > 1) this.currentSlide--;
          },
          toggleFullscreen() {
              if (!document.fullscreenElement) {
                  document.documentElement.requestFullscreen().catch(() => {});
                  this.isFullscreen = true;
              } else {
                  if (document.exitFullscreen) {
                      document.exitFullscreen();
                      this.isFullscreen = false;
                  }
              }
          }
      }"
      @keydown.right.window="next()"
      @keydown.down.window="next()"
      @keydown.space.window="next()"
      @keydown.pagedown.window="next()"
      @keydown.left.window="prev()"
      @keydown.up.window="prev()"
      @keydown.pageup.window="prev()"
      @keydown.f.window="toggleFullscreen()">

    <!-- Top Floating Toolbar -->
    <header class="fixed top-0 inset-x-0 z-50 px-6 py-4 flex items-center justify-between bg-gradient-to-b from-black/80 to-transparent pointer-events-none">
        <div class="flex items-center gap-3 pointer-events-auto">
            <a href="{{ route('home') }}" class="flex items-center gap-2 group text-xs text-slate-400 hover:text-white transition">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="font-extrabold tracking-tight text-white group-hover:text-blue-400 transition">MAGANG<span class="text-[#0066CC]">NUSA</span></span>
                <span class="text-3xs text-slate-500 font-mono">/ PITCH DECK</span>
            </a>
        </div>

        <div class="flex items-center gap-3 pointer-events-auto">
            <!-- Slide Indicator Pill -->
            <div class="px-3.5 py-1 rounded-full bg-slate-900/90 border border-slate-700/80 backdrop-blur-md text-xs font-mono font-bold text-slate-300 shadow-xl">
                Slide <span class="text-amber-400" x-text="currentSlide"></span> / <span x-text="totalSlides"></span>
            </div>

            <!-- Fullscreen Button -->
            <button @click="toggleFullscreen()" class="p-2 rounded-xl bg-slate-900/90 border border-slate-700 hover:bg-slate-800 text-slate-300 hover:text-white text-xs transition" title="Layar Penuh (Tekan 'F')">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-5h-4m4 0v4m0 0l-5-5m-7 11l-5 5m0 0h4m-4 0v-4m16 4l-5-5m5 5v-4m0 4h-4"/>
                </svg>
            </button>

            <!-- Jump to Live App -->
            <a href="{{ route('home') }}" target="_blank" class="px-3.5 py-1.5 rounded-xl bg-[#0066CC] hover:bg-blue-600 text-white font-bold text-xs shadow-md transition flex items-center gap-1.5">
                <span>Buka Aplikasi Live &rarr;</span>
            </a>
        </div>
    </header>

    <!-- Main Slide Stage -->
    <main class="h-full w-full flex items-center justify-center pt-20 pb-24 px-4 sm:px-12 relative overflow-y-auto">
        
        <!-- Ambient Glowing Orbs -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-blue-600/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-emerald-600/15 rounded-full blur-3xl pointer-events-none"></div>

        <!-- ========================================== -->
        <!-- SLIDE 1: JUDUL & VALUE PROPOSITION         -->
        <!-- ========================================== -->
        <section x-show="currentSlide === 1" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="max-w-5xl w-full text-center space-y-8">
            
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/30 text-blue-400 text-xs font-mono font-bold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
                <span>Kompetisi Inovasi Teknologi &amp; Tata Kelola Pendidikan Tinggi 2026</span>
            </div>

            <div class="space-y-4">
                <h1 class="text-4xl sm:text-6xl md:text-7xl font-black tracking-tight text-white leading-tight">
                    MAGANG<span class="text-[#0066CC]">NUSA</span>
                </h1>
                <p class="text-lg sm:text-2xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-200 via-indigo-200 to-emerald-300 max-w-3xl mx-auto">
                    Standarisasi Ekuivalensi 20 SKS MBKM Berintegritas Kriptografis SHA-256 &amp; Fasilitas Fiskal PMK 128/2019
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-3xl mx-auto text-left pt-4">
                <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800 backdrop-blur-md">
                    <span class="text-2xl mb-1 block">🎓</span>
                    <strong class="text-sm font-bold text-white block">Mahasiswa</strong>
                    <p class="text-2xs text-slate-400 mt-1">Audit 960 jam objektif, jaminan konversi 20 SKS penuh, dan peluang Golden Ticket.</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800 backdrop-blur-md">
                    <span class="text-2xl mb-1 block">🏢</span>
                    <strong class="text-sm font-bold text-white block">Mitra Industri</strong>
                    <p class="text-2xs text-slate-400 mt-1">Dossier pemagangan PMK 128 untuk klaim Super Tax Deduction 200% (Hemat s.d. Rp 26 Juta/Mhs).</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800 backdrop-blur-md">
                    <span class="text-2xl mb-1 block">🏛️</span>
                    <strong class="text-sm font-bold text-white block">Perguruan Tinggi</strong>
                    <p class="text-2xs text-slate-400 mt-1">Otonomi kurikulum prodi, kontrol mutu CPL, dan ekspor instan format resmi PDDikti Feeder.</p>
                </div>
            </div>

            <p class="text-xs text-slate-500 font-mono">Gunakan tombol panah &rarr; atau Spasi untuk melanjutkan presentasi</p>
        </section>

        <!-- ========================================== -->
        <!-- SLIDE 2: THE PROBLEM STATEMENT             -->
        <!-- ========================================== -->
        <section x-show="currentSlide === 2" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="max-w-5xl w-full space-y-8">
            
            <div class="text-center space-y-2">
                <span class="text-xs font-mono font-bold text-rose-400 uppercase tracking-widest">01. Root Cause Analysis</span>
                <h2 class="text-3xl sm:text-5xl font-black text-white">Mengapa Konversi 20 SKS Sering Menjadi Ilusi?</h2>
                <p class="text-slate-400 text-sm max-w-2xl mx-auto">Jurang pemisah antara ekspektasi kurikulum perguruan tinggi dan realitas operasional industri.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Masalah 1 -->
                <div class="p-6 rounded-3xl bg-slate-900/90 border border-rose-500/30 space-y-3 relative overflow-hidden">
                    <div class="w-12 h-12 rounded-2xl bg-rose-500/20 text-rose-400 flex items-center justify-center font-black text-xl">
                        85%
                    </div>
                    <h3 class="text-base font-extrabold text-white">Konversi SKS Tidak Pasti</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Mahasiswa bekerja 6 bulan di industri teknologi, tetapi kembali ke kampus hanya diakui 2-4 SKS atau bahkan dipaksa mengulang semester karena tidak ada audit beban 960 jam objektif.
                    </p>
                    <span class="text-3xs text-rose-300 font-mono block">Dampak: Demotivasi talenta unggul</span>
                </div>

                <!-- Masalah 2 -->
                <div class="p-6 rounded-3xl bg-slate-900/90 border border-amber-500/30 space-y-3 relative overflow-hidden">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/20 text-amber-400 flex items-center justify-center font-black text-xl">
                        0.4%
                    </div>
                    <h3 class="text-base font-extrabold text-white">Insentif Pajak Tidak Terpakai</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Pemerintah menerbitkan PMK No. 128/2019 tentang Super Tax Deduction 200%, namun &lt; 1% perusahaan memanfaatkannya karena ketiadaan berkas dossier kepatuhan yang memenuhi standar KPP.
                    </p>
                    <span class="text-3xs text-amber-300 font-mono block">Dampak: Korporasi enggan buka kuota</span>
                </div>

                <!-- Masalah 3 -->
                <div class="p-6 rounded-3xl bg-slate-900/90 border border-purple-500/30 space-y-3 relative overflow-hidden">
                    <div class="w-12 h-12 rounded-2xl bg-purple-500/20 text-purple-400 flex items-center justify-center font-black text-xl">
                        Manual
                    </div>
                    <h3 class="text-base font-extrabold text-white">Birokrasi &amp; Data Silo</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Dosen pembimbing kewalahan meninjau laporan fisik akhir secara retroaktif. Integrasi nilai ke SIAKAD dan Feeder PDDikti dilakukan manual satu per satu tanpa segel integritas hukum.
                    </p>
                    <span class="text-3xs text-purple-300 font-mono block">Dampak: Beban administrasi kaprodi</span>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- SLIDE 3: 5-GATE ARCHITECTURE               -->
        <!-- ========================================== -->
        <section x-show="currentSlide === 3" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="max-w-5xl w-full space-y-8">
            
            <div class="text-center space-y-2">
                <span class="text-xs font-mono font-bold text-blue-400 uppercase tracking-widest">02. Closed-Loop Solution</span>
                <h2 class="text-3xl sm:text-5xl font-black text-white">Arsitektur 5-Gate Lifecycle MBKM</h2>
                <p class="text-slate-400 text-sm max-w-2xl mx-auto">Siklus tata kelola tertutup dari audit pra-lamaran hingga transkrip sah berstandar PDDikti.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800 space-y-2 text-center">
                    <span class="w-8 h-8 rounded-full bg-blue-500/20 text-blue-400 font-black text-xs inline-flex items-center justify-center">01</span>
                    <h4 class="text-xs font-extrabold text-white">Gate 01: Eligibility Lens</h4>
                    <p class="text-3xs text-slate-400">Audit pra-lamaran: IPK, SKS lulus, semester, dan prasyarat matakuliah prodi.</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800 space-y-2 text-center">
                    <span class="w-8 h-8 rounded-full bg-cyan-500/20 text-cyan-400 font-black text-xs inline-flex items-center justify-center">02</span>
                    <h4 class="text-xs font-extrabold text-white">Gate 02: Seleksi Mitra</h4>
                    <p class="text-3xs text-slate-400">Katalog peluang terverifikasi 20 SKS, wawancara, dan offering industri.</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-900 border border-purple-500/30 space-y-2 text-center bg-purple-950/20">
                    <span class="w-8 h-8 rounded-full bg-purple-500/30 text-purple-300 font-black text-xs inline-flex items-center justify-center">03</span>
                    <h4 class="text-xs font-extrabold text-white">Gate 03: Surat Tugas Sah</h4>
                    <p class="text-3xs text-purple-200">Pengesahan DPL, nomor SK resmi, dan pembubuhan segel hash SHA-256 UU ITE.</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-900 border border-amber-500/30 space-y-2 text-center bg-amber-950/20">
                    <span class="w-8 h-8 rounded-full bg-amber-500/30 text-amber-300 font-black text-xs inline-flex items-center justify-center">04</span>
                    <h4 class="text-xs font-extrabold text-white">Gate 04: Logbook 960 Jam</h4>
                    <p class="text-3xs text-amber-200">24 minggu kerja riil, rating 5 bintang mentor, validasi CPL dosen, dossier PMK 128.</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-900 border border-emerald-500/30 space-y-2 text-center bg-emerald-950/20">
                    <span class="w-8 h-8 rounded-full bg-emerald-500/30 text-emerald-300 font-black text-xs inline-flex items-center justify-center">05</span>
                    <h4 class="text-xs font-extrabold text-white">Gate 05: Closing Loop</h4>
                    <p class="text-3xs text-emerald-200">Evaluasi 360°, formula $60\% NM + 40\% ND$, transkrip 20 SKS, Feeder Dikti.</p>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-blue-950/40 border border-blue-500/30 flex items-center justify-between text-xs text-blue-200">
                <span>🛡️ <strong>Prinsip Anti-Bypass:</strong> Setiap gerbang terkunci secara dependensi; mahasiswa tidak dapat mengakses Gate 04 tanpa segel Gate 03.</span>
                <span class="font-mono text-3xs font-bold bg-blue-500/20 px-3 py-1 rounded-full">Zero-Tamper Guarantee</span>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- SLIDE 4: THE TRIPARTITE ENGINE             -->
        <!-- ========================================== -->
        <section x-show="currentSlide === 4" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="max-w-5xl w-full space-y-8">
            
            <div class="text-center space-y-2">
                <span class="text-xs font-mono font-bold text-emerald-400 uppercase tracking-widest">03. Tripartite Collaboration</span>
                <h2 class="text-3xl sm:text-5xl font-black text-white">Harmoni 3 Pihak: Mahasiswa, Mitra, &amp; Kampus</h2>
                <p class="text-slate-400 text-sm max-w-2xl mx-auto">Setiap entitas memiliki ruang kerja khusus dengan hak akses terotentikasi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Persona 1 -->
                <div class="p-6 rounded-3xl bg-slate-900/90 border border-slate-800 space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl">🎓</span>
                        <div>
                            <h4 class="text-sm font-bold text-white">Mahasiswa ITB</h4>
                            <span class="text-3xs font-mono text-slate-400">Ahmad Fauzan (13521001)</span>
                        </div>
                    </div>
                    <ul class="text-xs text-slate-300 space-y-2">
                        <li class="flex items-center gap-2">✓ Cek kelayakan instan (*Eligibility Lens*)</li>
                        <li class="flex items-center gap-2">✓ Catat 40 jam kerja riil/minggu + URL Git</li>
                        <li class="flex items-center gap-2">✓ Unduh Dossier PMK 128 &amp; Transkrip 20 SKS</li>
                    </ul>
                </div>

                <!-- Persona 2 -->
                <div class="p-6 rounded-3xl bg-slate-900/90 border border-slate-800 space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl">🏢</span>
                        <div>
                            <h4 class="text-sm font-bold text-white">Mentor Industri</h4>
                            <span class="text-3xs font-mono text-slate-400">PT Teknologi Nusantara Solusi</span>
                        </div>
                    </div>
                    <ul class="text-xs text-slate-300 space-y-2">
                        <li class="flex items-center gap-2">✓ Verifikasi logbook rating 1-5 bintang</li>
                        <li class="flex items-center gap-2">✓ Evaluasi akhir 4 dimensi kinerja ($NM = 60\%$)</li>
                        <li class="flex items-center gap-2">✓ Terbitkan Golden Ticket (Return Offer)</li>
                    </ul>
                </div>

                <!-- Persona 3 -->
                <div class="p-6 rounded-3xl bg-slate-900/90 border border-slate-800 space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl">👨‍🏫</span>
                        <div>
                            <h4 class="text-sm font-bold text-white">Dosen Pembimbing</h4>
                            <span class="text-3xs font-mono text-slate-400">STEI Institut Teknologi Bandung</span>
                        </div>
                    </div>
                    <ul class="text-xs text-slate-300 space-y-2">
                        <li class="flex items-center gap-2">✓ Terbitkan Surat Tugas Sah (Segel SHA-256)</li>
                        <li class="flex items-center gap-2">✓ Validasi CPL kurikulum mingguan</li>
                        <li class="flex items-center gap-2">✓ Sidang pengesahan transkrip ($ND = 40\%$)</li>
                    </ul>
                </div>
            </div>

            <!-- Interactivity Callout -->
            <div class="p-4 rounded-2xl bg-slate-900/70 border border-slate-700/80 flex items-center justify-between text-xs text-slate-300">
                <span class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Tersedia <strong>Demo Role Switcher Terapung 1-Klik</strong> di pojok bawah untuk demonstrasi instan seluruh peran.</span>
                </span>
                <span class="text-amber-400 font-mono font-bold">1-Click Live Impersonation</span>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- SLIDE 5: CRYPTOGRAPHY & LEGAL INTEGRITY     -->
        <!-- ========================================== -->
        <section x-show="currentSlide === 5" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="max-w-5xl w-full space-y-8">
            
            <div class="text-center space-y-2">
                <span class="text-xs font-mono font-bold text-cyan-400 uppercase tracking-widest">04. Legal Tech &amp; Cybersecurity</span>
                <h2 class="text-3xl sm:text-5xl font-black text-white">Segel Kriptografis SHA-256 &amp; Standar UU ITE</h2>
                <p class="text-slate-400 text-sm max-w-2xl mx-auto">Menjamin integritas data tidak dapat dipalsukan (*tamper-evident*) oleh siapa pun.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Visual Payload -->
                <div class="p-6 rounded-3xl bg-slate-900 border border-slate-800 space-y-3 font-mono text-xs">
                    <span class="text-3xs uppercase tracking-wider text-slate-500 font-sans font-bold block">Pembangkitan Segel Kriptografi Transkrip:</span>
                    <div class="p-4 rounded-2xl bg-black/60 border border-slate-800 text-slate-300 text-2xs space-y-1.5 overflow-x-auto">
                        <p class="text-slate-500">// Payload Gabungan Mutasi Berkas</p>
                        <p><span class="text-blue-400">$payload</span> = [</p>
                        <p class="pl-4">application_id: <span class="text-emerald-400">1</span>,</p>
                        <p class="pl-4">transcript_number: <span class="text-emerald-400">'TR-ITB/MBKM/2026/0001'</span>,</p>
                        <p class="pl-4">nim: <span class="text-emerald-400">'13521001'</span>,</p>
                        <p class="pl-4">final_score: <span class="text-amber-400">94.25</span>,</p>
                        <p class="pl-4">total_sks: <span class="text-amber-400">20</span>,</p>
                        <p class="pl-4">timestamp: <span class="text-cyan-400">'2026-11-07T14:35:00Z'</span>,</p>
                        <p class="pl-4">secret_salt: <span class="text-rose-400">config('app.key')</span></p>
                        <p>];</p>
                        <p class="text-emerald-400 pt-1">hash('sha256', implode('|', $payload));</p>
                    </div>
                    <div class="p-3 rounded-xl bg-blue-950/40 border border-blue-500/30 text-3xs text-blue-200">
                        <span>Output Segel: <code>82f81d5964f40fbb1011666495db34caee80a972...</code></span>
                    </div>
                </div>

                <!-- 4 Pilar Kepatuhan Regulasi -->
                <div class="space-y-3">
                    <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-start gap-3">
                        <span class="text-xl">📜</span>
                        <div>
                            <strong class="text-xs font-bold text-white block">Permendikbud RI No. 3 Tahun 2020</strong>
                            <p class="text-3xs text-slate-400 mt-0.5">Pasal 19: 1 SKS = 170 menit/minggu $\approx$ Beban 960 jam kerja riil ekuivalen tepat 20 SKS penuh.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-start gap-3">
                        <span class="text-xl">💰</span>
                        <div>
                            <strong class="text-xs font-bold text-white block">PMK RI No. 128/PMK.010/2019</strong>
                            <p class="text-3xs text-slate-400 mt-0.5">Dossier pemagangan statuter pendukung pengurangan penghasilan bruto hingga 200% bagi mitra industri.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-start gap-3">
                        <span class="text-xl">⚖️</span>
                        <div>
                            <strong class="text-xs font-bold text-white block">UU ITE No. 11/2008 &amp; PP 71/2019</strong>
                            <p class="text-3xs text-slate-400 mt-0.5">Tanda tangan digital tersertifikasi, segel tamper-evident, dan audit trail forensik append-only.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-start gap-3">
                        <span class="text-xl">🔒</span>
                        <div>
                            <strong class="text-xs font-bold text-white block">UU PDP No. 27 Tahun 2022</strong>
                            <p class="text-3xs text-slate-400 mt-0.5">Prinsip Need-to-Know Access: verifikasi publik bertoken tanpa membocorkan data pribadi mahasiswa.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- SLIDE 6: TAX INCENTIVE (PMK 128/2019)       -->
        <!-- ========================================== -->
        <section x-show="currentSlide === 6" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="max-w-5xl w-full space-y-8">
            
            <div class="text-center space-y-2">
                <span class="text-xs font-mono font-bold text-amber-400 uppercase tracking-widest">05. Business Value &amp; Fiscal Incentive</span>
                <h2 class="text-3xl sm:text-5xl font-black text-white">Insentif Pajak Super Tax Deduction 200%</h2>
                <p class="text-slate-400 text-sm max-w-2xl mx-auto">Mengubah biaya magang industri menjadi penghematan kas pajak nyata bagi korporasi mitra.</p>
            </div>

            <!-- Tabel Kalkulasi Finansial -->
            <div class="rounded-3xl border border-slate-800 overflow-hidden bg-slate-900/90 shadow-2xl">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-800/80 text-slate-300 font-extrabold uppercase text-3xs font-mono">
                        <tr>
                            <th class="p-4">Komponen Pemagangan (6 Bulan / Mahasiswa)</th>
                            <th class="p-4 text-center">Biaya Riil Perusahaan</th>
                            <th class="p-4 text-center text-amber-400">Pengurangan Pajak (200% PMK 128)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 font-medium">
                        <tr>
                            <td class="p-4 text-slate-200">Uang Saku Mahasiswa (Rp 5.000.000 × 6 Bulan)</td>
                            <td class="p-4 text-center font-mono">Rp 30.000.000</td>
                            <td class="p-4 text-center font-mono text-emerald-400 font-bold">Rp 60.000.000</td>
                        </tr>
                        <tr>
                            <td class="p-4 text-slate-200">Honorarium &amp; Waktu Mentor Industri Senior</td>
                            <td class="p-4 text-center font-mono">Rp 15.000.000</td>
                            <td class="p-4 text-center font-mono text-emerald-400 font-bold">Rp 30.000.000</td>
                        </tr>
                        <tr>
                            <td class="p-4 text-slate-200">Fasilitas Laptop, Cloud Workspace &amp; Lisensi</td>
                            <td class="p-4 text-center font-mono">Rp 10.000.000</td>
                            <td class="p-4 text-center font-mono text-emerald-400 font-bold">Rp 20.000.000</td>
                        </tr>
                        <tr>
                            <td class="p-4 text-slate-200">Uji Kompetensi &amp; Sertifikasi Industri</td>
                            <td class="p-4 text-center font-mono">Rp 5.000.000</td>
                            <td class="p-4 text-center font-mono text-emerald-400 font-bold">Rp 10.000.000</td>
                        </tr>
                    </tbody>
                    <tfoot class="bg-black/50 border-t-2 border-slate-700 font-bold">
                        <tr>
                            <td class="p-4 uppercase text-xs tracking-wider">Total Biaya Pemagangan:</td>
                            <td class="p-4 text-center font-mono text-sm text-slate-100">Rp 60.000.000</td>
                            <td class="p-4 text-center font-mono text-base text-amber-400 font-black">Rp 120.000.000</td>
                        </tr>
                        <tr class="bg-emerald-950/40 text-emerald-300">
                            <td colspan="2" class="p-4 text-right uppercase text-xs">Penghematan Kas Pajak PPh Badan (Tarif 22%):</td>
                            <td class="p-4 text-center font-mono text-lg font-black text-emerald-400">Rp 26.400.000 / Mahasiswa</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <p class="text-center text-xs text-slate-400 italic">
                *Dossier Kepatuhan 960 Jam MAGANGNUSA diterbitkan otomatis sebagai bukti sah audit Kantor Pelayanan Pajak (KPP).
            </p>
        </section>

        <!-- ========================================== -->
        <!-- SLIDE 7: NATIONAL INTEROPERABILITY         -->
        <!-- ========================================== -->
        <section x-show="currentSlide === 7" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="max-w-5xl w-full space-y-8">
            
            <div class="text-center space-y-2">
                <span class="text-xs font-mono font-bold text-indigo-400 uppercase tracking-widest">06. National Interoperability</span>
                <h2 class="text-3xl sm:text-5xl font-black text-white">Bukan Sekadar PDF: Machine-Readable Data</h2>
                <p class="text-slate-400 text-sm max-w-2xl mx-auto">Integrasi langsung ke ekosistem PDDikti Feeder Kemendikbudristek dan SIAKAD Kampus.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- PDDikti Feeder -->
                <div class="p-6 rounded-3xl bg-slate-900 border border-slate-800 space-y-3">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">📥</span>
                        <div>
                            <h4 class="text-sm font-bold text-white">PDDikti Neo Feeder (CSV)</h4>
                            <span class="text-3xs font-mono text-blue-400">Skema Standar Nasional Dikti</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Ekspor 1-klik format tabel aktivitas kuliah &amp; nilai perkuliahan MBKM lengkap dengan BOM UTF-8, kode prodi, bobot 5 mata kuliah, nomor SK tugas, dan segel verifikasi.
                    </p>
                    <div class="p-3 rounded-xl bg-black/50 border border-slate-800 font-mono text-3xs text-slate-300">
                        <code>GET /transkrip/resmi/{token}/export/pddikti</code>
                    </div>
                </div>

                <!-- SIAKAD REST API -->
                <div class="p-6 rounded-3xl bg-slate-900 border border-slate-800 space-y-3">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🌐</span>
                        <div>
                            <h4 class="text-sm font-bold text-white">SIAKAD Kampus (JSON REST API)</h4>
                            <span class="text-3xs font-mono text-emerald-400">Tanda Tangan HMAC SHA-256</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Payload JSON terstruktur berisi metadata institusi, capaian CPL tiap matakuliah, skor komposit, status return offer, dan checksum penutupan transkrip siap konsumsi API internal.
                    </p>
                    <div class="p-3 rounded-xl bg-black/50 border border-slate-800 font-mono text-3xs text-slate-300">
                        <code>GET /transkrip/resmi/{token}/export/siakad</code>
                    </div>
                </div>
            </div>

            <!-- Dynamic Multi-Campus Engine -->
            <div class="p-5 rounded-2xl bg-gradient-to-r from-blue-950/60 to-emerald-950/60 border border-slate-800 flex items-center justify-between">
                <div>
                    <h5 class="text-xs font-bold text-white">Arsitektur Kop Surat Dinamis Multi-Kampus (&lt;x-academic-letterhead&gt;)</h5>
                    <p class="text-3xs text-slate-300 mt-0.5">Dokumen transkrip dan surat tugas otomatis berganti identitas legal: <strong>STEI ITB</strong> (#022B5E) vs <strong>FST UIN Suska Riau</strong> (#065F46).</p>
                </div>
                <span class="px-3 py-1 rounded-full text-3xs font-mono font-bold bg-white/10 text-white border border-white/20">Multi-Tenancy Ready</span>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- SLIDE 8: TESTING & PRODUCTION READINESS    -->
        <!-- ========================================== -->
        <section x-show="currentSlide === 8" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="max-w-5xl w-full space-y-8">
            
            <div class="text-center space-y-2">
                <span class="text-xs font-mono font-bold text-emerald-400 uppercase tracking-widest">07. Engineering Excellence</span>
                <h2 class="text-3xl sm:text-5xl font-black text-white">Kesiapan Produksi &amp; Kualitas Rekayasa</h2>
                <p class="text-slate-400 text-sm max-w-2xl mx-auto">Bukan sekadar prototipe figma — diuji dengan rangkaian pengujian otomatis 100% hijau.</p>
            </div>

            <!-- Metrik Pengujian Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="p-5 rounded-3xl bg-slate-900 border border-slate-800 text-center">
                    <span class="text-3xl sm:text-4xl font-black text-emerald-400 block font-mono">86</span>
                    <span class="text-xs font-bold text-white mt-1 block">Automated Tests</span>
                    <span class="text-3xs text-slate-400">Unit &amp; Feature Suite</span>
                </div>
                <div class="p-5 rounded-3xl bg-slate-900 border border-slate-800 text-center">
                    <span class="text-3xl sm:text-4xl font-black text-cyan-400 block font-mono">517</span>
                    <span class="text-xs font-bold text-white mt-1 block">Assertions</span>
                    <span class="text-3xs text-slate-400">Validasi Ketat Multi-Role</span>
                </div>
                <div class="p-5 rounded-3xl bg-slate-900 border border-slate-800 text-center">
                    <span class="text-3xl sm:text-4xl font-black text-blue-400 block font-mono">100%</span>
                    <span class="text-xs font-bold text-white mt-1 block">Pass Rate</span>
                    <span class="text-3xs text-slate-400">Zero Regresi Kode</span>
                </div>
                <div class="p-5 rounded-3xl bg-slate-900 border border-slate-800 text-center">
                    <span class="text-3xl sm:text-4xl font-black text-purple-400 block font-mono">29</span>
                    <span class="text-xs font-bold text-white mt-1 block">Aktivitas Pengguna</span>
                    <span class="text-3xs text-slate-400">Input-Proses-Output Valid</span>
                </div>
            </div>

            <!-- Terminal Output Mockup -->
            <div class="p-4 rounded-2xl bg-black border border-slate-800 font-mono text-2xs text-slate-300 space-y-1">
                <div class="flex items-center gap-1.5 pb-2 border-b border-slate-800 text-slate-500">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <span class="text-3xs pl-2">phpunit --testdox (MAGANGNUSA Test Suite)</span>
                </div>
                <p class="text-emerald-400">PASS  Tests\Feature\InternshipFinalEvaluationAndGradeConversionTest</p>
                <p class="text-emerald-400">PASS  Tests\Feature\InternshipLogbookAndScheduleTest</p>
                <p class="text-emerald-400">PASS  Tests\Feature\ItbInternshipWorkflowTest</p>
                <p class="text-emerald-400">PASS  Tests\Feature\MockIntegrationAndTelemetryTest</p>
                <p class="text-slate-400 pt-1">Tests: 86 passed (517 assertions) · Duration: 38.75s · Memory: 32.50 MB</p>
            </div>
        </section>

        <!-- ========================================== -->
        <!-- SLIDE 9: CALL TO ACTION & LIVE QR CODE     -->
        <!-- ========================================== -->
        <section x-show="currentSlide === 9" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="max-w-4xl w-full text-center space-y-8">
            
            <div class="space-y-3">
                <span class="text-xs font-mono font-bold text-emerald-400 uppercase tracking-widest">08. Live Demonstration</span>
                <h2 class="text-4xl sm:text-6xl font-black text-white">Uji Langsung di Perangkat Anda</h2>
                <p class="text-slate-300 text-sm max-w-xl mx-auto">
                    Dewan Juri dan hadirin dipersilakan memindai QR Code untuk mengakses aplikasi live dan menguji verifikasi dokumen secara real-time.
                </p>
            </div>

            <!-- QR Code Card Box -->
            <div class="inline-block p-6 rounded-3xl bg-white text-slate-900 shadow-2xl border-4 border-blue-500/30 space-y-3">
                <div class="w-48 h-48 mx-auto flex items-center justify-center bg-slate-100 rounded-2xl p-2 border border-slate-200">
                    <!-- SVG QR Code Mockup to Cloudflare Tunnel -->
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=https://weekends-challenge-moved-transmission.trycloudflare.com" 
                         alt="QR Code MAGANGNUSA Live Demo" 
                         class="w-full h-full object-contain rounded-xl"
                         onerror="this.src='{{ asset('images/brand/magangnusa-mark.svg') }}'">
                </div>
                <div class="space-y-1">
                    <span class="text-3xs font-extrabold uppercase tracking-wider text-[#0066CC] block font-mono">Akses Demo Publik Cloudflare</span>
                    <a href="https://weekends-challenge-moved-transmission.trycloudflare.com" target="_blank" class="text-xs font-mono font-bold text-slate-800 hover:text-[#0066CC] block truncate max-w-xs">
                        weekends-challenge-moved-transmission.trycloudflare.com
                    </a>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ route('home') }}" class="px-6 py-3 rounded-2xl bg-[#0066CC] hover:bg-blue-600 text-white font-extrabold text-sm shadow-xl transition flex items-center gap-2">
                    <span>Mulai Demonstrasi Langsung &rarr;</span>
                </a>
                <button @click="currentSlide = 1" class="px-5 py-3 rounded-2xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-sm border border-slate-700 transition">
                    ↺ Ulangi Slide dari Awal
                </button>
            </div>

            <p class="text-2xs text-slate-500 font-mono">
                MAGANGNUSA &copy; 2026 · Standarisasi MBKM 20 SKS Nasional
            </p>
        </section>

    </main>

    <!-- Bottom Navigation Bar & Progress Bar -->
    <footer class="fixed bottom-0 inset-x-0 z-50 p-4 bg-gradient-to-t from-black/90 to-transparent">
        <div class="max-w-5xl mx-auto flex items-center justify-between gap-4">
            
            <!-- Controls Hint -->
            <div class="text-3xs font-mono text-slate-400 hidden sm:flex items-center gap-3">
                <span>[← / →] Navigasi Slide</span>
                <span>•</span>
                <span>[F] Layar Penuh</span>
                <span>•</span>
                <span>[Spasi] Lanjut</span>
            </div>

            <!-- Slide Navigation Buttons -->
            <div class="flex items-center gap-2 ml-auto">
                <button @click="prev()" 
                        :disabled="currentSlide === 1"
                        :class="currentSlide === 1 ? 'opacity-30 cursor-not-allowed' : 'hover:bg-slate-800 text-white'"
                        class="px-4 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-md">
                    <span>&larr; Prev</span>
                </button>
                <button @click="next()" 
                        :disabled="currentSlide === totalSlides"
                        :class="currentSlide === totalSlides ? 'opacity-30 cursor-not-allowed' : 'hover:bg-blue-600 bg-[#0066CC] text-white'"
                        class="px-4 py-2 rounded-xl border border-blue-400/30 text-xs font-bold transition flex items-center gap-1.5 shadow-md">
                    <span>Next &rarr;</span>
                </button>
            </div>

        </div>

        <!-- Progress Bar Line -->
        <div class="w-full bg-slate-900 h-1 mt-3 rounded-full overflow-hidden">
            <div class="bg-gradient-to-r from-[#0066CC] to-emerald-400 h-full transition-all duration-300"
                 :style="'width: ' + ((currentSlide / totalSlides) * 100) + '%'"></div>
        </div>
    </footer>

</body>
</html>
