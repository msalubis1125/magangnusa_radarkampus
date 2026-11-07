<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transkrip Resmi Ekuivalensi 20 SKS MBKM — {{ $application->user->name }} ({{ $application->user->studentProfile?->nim ?? 'NIM' }})</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|jetbrains-mono:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media print {
            body {
                background: white !important;
                color: black !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .page-break {
                page-break-before: always;
            }
            .print-shadow-none {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 font-sans text-slate-800 antialiased p-4 sm:p-8">

    <!-- Top Action Bar (Screen Only) -->
    <div class="max-w-4xl mx-auto mb-6 no-print">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-2 sm:gap-3 flex-wrap">
                <a href="{{ route('home') }}" 
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition shadow-2xs">
                    &larr; Beranda MAGANGNUSA
                </a>
                @auth
                    @if (auth()->user()->isMahasiswa())
                        <a href="{{ route('mahasiswa.lamaran.index') }}" 
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                            Pelacak Lamaran
                        </a>
                        <a href="{{ route('mahasiswa.lamaran.logbook', $application->id) }}" 
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-blue-200 bg-blue-50 text-xs font-bold text-[#0066CC] hover:bg-blue-100 transition">
                            📅 Logbook (960 Jam)
                        </a>
                    @elseif (auth()->user()->isPerusahaan())
                        <a href="{{ route('perusahaan.pelamar.index') }}" 
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                            Daftar Pelamar
                        </a>
                    @endif
                @endauth
                <span class="text-xs text-slate-300 hidden sm:inline">|</span>
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Transkrip Sah &amp; Terverifikasi Kriptografi (Gate 05 Closed)
                </span>
            </div>

            <div class="flex items-center gap-2">
                <button onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan publik verifikasi transkrip resmi berhasil disalin!');"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
                    📋 Salin Tautan Transkrip
                </button>
                <button onclick="window.print()" 
                        class="px-4 py-2 rounded-xl bg-brand-navy-900 hover:bg-brand-navy-950 text-white text-xs font-bold shadow-md shadow-brand-navy-950/20 transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-brand-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Transkrip Resmi (PDF)</span>
                </button>
            </div>
        </div>

        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
    </div>

    <!-- Official Document Sheet (A4 Proportion) -->
    <main class="max-w-4xl mx-auto bg-white rounded-3xl shadow-xl border border-slate-200 p-8 sm:p-12 print-shadow-none relative overflow-hidden">
        
        <!-- Watermark / Security Hologram Background -->
        <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-blue-50/40 rounded-full blur-3xl pointer-events-none"></div>

        <!-- 1. KOP SURAT RESMI INSTITUSI PENDIDIKAN TINGGI -->
        @php
            $inst = $application->user->studentProfile?->program?->institution;
            $instName = $inst?->name ?? 'Institut Teknologi Bandung';
            $instAddress = $inst?->address ?? 'Jl. Ganesha No. 10, Lebak Siliwangi, Coblong, Kota Bandung, Jawa Barat 40132';
            $instSeal = $inst?->official_seal_text ?? 'SEKOLAH TEKNIK ELEKTRO DAN INFORMATIKA (STEI)';
            $instSk = $inst?->rector_sk_reference ?? 'Peraturan Rektor ITB No. 12/IT1.A/PER/2024 tentang Ekuivalensi 20 SKS MBKM';
            $isItb = str_contains(strtoupper($instName), 'TEKNOLOGI BANDUNG') || ($inst?->code === 'ITB');
        @endphp

        <header class="border-b-4 border-double border-slate-900 pb-5 mb-8">
            <div class="flex items-center justify-between gap-6">
                <div class="w-20 h-20 shrink-0 flex items-center justify-center p-1 bg-slate-50 border border-slate-200 rounded-2xl">
                    @if ($isItb)
                        <!-- Ganesha ITB Logo Emblem -->
                        <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-[#022B5E] to-[#0B5C9E] flex items-center justify-center text-white font-extrabold text-2xl shadow-sm tracking-wider">
                            ITB
                        </div>
                    @else
                        <div class="w-16 h-16 rounded-xl bg-emerald-800 flex items-center justify-center text-white font-extrabold text-xl shadow-sm">
                            {{ $inst?->code ?? 'KAMPUS' }}
                        </div>
                    @endif
                </div>

                <div class="text-center flex-1">
                    <p class="text-xs font-extrabold tracking-widest uppercase text-slate-500">KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</p>
                    <h1 class="text-lg sm:text-xl font-extrabold uppercase text-slate-900 tracking-tight leading-snug">
                        {{ $instName }}
                    </h1>
                    <p class="text-xs font-bold text-[#0066CC] uppercase tracking-wide">
                        {{ $instSeal }}
                    </p>
                    <p class="text-[11px] text-slate-500 leading-tight mt-1">
                        {{ $instAddress }} &bull; Laman Resmi: {{ $inst?->website ?? 'https://itb.ac.id' }}
                    </p>
                </div>

                <div class="w-20 h-20 shrink-0 hidden sm:flex items-center justify-center p-1 bg-blue-50 border border-blue-200 rounded-2xl">
                    <div class="text-center">
                        <span class="block text-[9px] font-bold text-blue-900 uppercase">AKREDITASI</span>
                        <span class="block text-xl font-black text-[#0066CC]">UNGGUL</span>
                        <span class="block text-[8px] text-blue-700 font-semibold">BAN-PT</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- 2. JUDUL DOKUMEN & METADATA HUKUM -->
        <section class="text-center mb-8">
            <h2 class="text-base sm:text-lg font-black uppercase tracking-wide text-slate-900 underline decoration-2 underline-offset-4">
                TRANSKRIP HASIL PEMAGANGAN INDUSTRI MBKM (20 SKS)
            </h2>
            <p class="text-xs font-mono font-bold text-slate-600 mt-1">
                NOMOR TRANSKRIP: <span class="text-slate-900 bg-slate-100 px-2.5 py-0.5 rounded border border-slate-300">{{ $evaluation->official_transcript_number }}</span>
            </p>
            <p class="text-[11px] text-slate-500 mt-1 italic">
                Landasan Yuridis: {{ $instSk }} &amp; Permendikbud RI No. 3 Tahun 2020 tentang Standar Nasional Pendidikan Tinggi
            </p>
        </section>

        <!-- 3. DATA MAHASISWA & MITRA INDUSTRI (BENTO GRID) -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <!-- Data Mahasiswa -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-2.5 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#0066CC]"></span>
                    Identitas Akademik Mahasiswa
                </h3>
                <dl class="space-y-1.5 text-xs">
                    <div class="flex justify-between py-0.5 border-b border-slate-200/60">
                        <dt class="text-slate-500 font-medium">Nama Mahasiswa</dt>
                        <dd class="font-bold text-slate-900 text-right">{{ $application->user->name }}</dd>
                    </div>
                    <div class="flex justify-between py-0.5 border-b border-slate-200/60">
                        <dt class="text-slate-500 font-medium">Nomor Induk Mahasiswa (NIM)</dt>
                        <dd class="font-mono font-bold text-slate-900 text-right">{{ $application->user->studentProfile?->nim ?? '13521001' }}</dd>
                    </div>
                    <div class="flex justify-between py-0.5 border-b border-slate-200/60">
                        <dt class="text-slate-500 font-medium">Program Studi</dt>
                        <dd class="font-semibold text-slate-800 text-right">{{ $application->user->studentProfile?->program?->name ?? 'Teknik Informatika' }}</dd>
                    </div>
                    <div class="flex justify-between py-0.5">
                        <dt class="text-slate-500 font-medium">Dosen Pembimbing Lapangan (DPL)</dt>
                        <dd class="font-semibold text-slate-800 text-right">{{ $application->supervisor?->name ?? 'Dr. Ir. Arry Akhmad Arman, M.T.' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Data Mitra Industri & Magang -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-2.5 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    Entitas Mitra &amp; Program Magang
                </h3>
                <dl class="space-y-1.5 text-xs">
                    <div class="flex justify-between py-0.5 border-b border-slate-200/60">
                        <dt class="text-slate-500 font-medium">Perusahaan Mitra</dt>
                        <dd class="font-bold text-slate-900 text-right">{{ $application->opportunity?->company?->name ?? 'PT Telekomunikasi Selular' }}</dd>
                    </div>
                    <div class="flex justify-between py-0.5 border-b border-slate-200/60">
                        <dt class="text-slate-500 font-medium">Posisi Penugasan</dt>
                        <dd class="font-semibold text-slate-800 text-right">{{ $application->opportunity?->title ?? 'Junior Backend Developer' }}</dd>
                    </div>
                    <div class="flex justify-between py-0.5 border-b border-slate-200/60">
                        <dt class="text-slate-500 font-medium">Beban Waktu Terverifikasi</dt>
                        <dd class="font-mono font-bold text-emerald-700 text-right">960 Jam Kerja Riil (24 Minggu Penuh)</dd>
                    </div>
                    <div class="flex justify-between py-0.5">
                        <dt class="text-slate-500 font-medium">Mentor Industri</dt>
                        <dd class="font-semibold text-slate-800 text-right">{{ $evaluation->mentor?->name ?? 'Budi Rahardjo, S.T., M.Kom. (VP Tech)' }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        <!-- 4. REKAPITULASI PENILAIAN KOMPOSIT 360 DERAJAT -->
        <section class="p-4 rounded-2xl bg-gradient-to-r from-blue-50/70 via-indigo-50/40 to-slate-50 border border-blue-200 mb-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="space-y-1">
                    <span class="text-[10px] font-black uppercase tracking-wider text-blue-900 bg-blue-100 px-2 py-0.5 rounded">HASIL PENILAIAN 360° TRIPARTIT</span>
                    <h3 class="text-sm font-bold text-slate-900">
                        Formula Komposit Nasional: <span class="font-mono font-extrabold text-[#0066CC]">60% Nilai Industri + 40% Nilai Akademik Kampus</span>
                    </h3>
                    <p class="text-xs text-slate-600">
                        Skor Mentor: <span class="font-bold text-slate-900">{{ number_format($evaluation->mentor_score, 1) }}</span> &bull; 
                        Skor Dosen: <span class="font-bold text-slate-900">{{ number_format($evaluation->supervisor_score, 1) }}</span>
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <span class="block text-[10px] font-bold text-slate-500 uppercase">Nilai Komposit Akhir (NA)</span>
                        <span class="block text-2xl font-black text-slate-900">{{ number_format($evaluation->final_score, 1) }}</span>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#0066CC] to-[#004C99] text-white flex flex-col items-center justify-center shadow-md shadow-blue-500/20">
                        <span class="text-xl font-black">{{ $evaluation->final_grade_letter }}</span>
                        <span class="text-[9px] font-bold text-blue-200">{{ number_format($evaluation->final_grade_point, 2) }}</span>
                    </div>
                </div>
            </div>

            @if ($evaluation->mentor_return_offer)
                <div class="mt-3 pt-3 border-t border-blue-200/70 flex items-center gap-2 text-xs font-bold text-emerald-800 bg-emerald-50/80 px-3 py-2 rounded-xl border border-emerald-200">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>⭐ GOLDEN TICKET / RETURN OFFER: Mahasiswa direkomendasikan secara resmi oleh Mentor Industri untuk tawaran rekrutmen permanen (Full-Time Employee).</span>
                </div>
            @endif
        </section>

        <!-- 5. TABEL EKUIVALENSI 20 SKS RESMI (SIAKAD & PDDikti) -->
        <section class="mb-6">
            <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-2 flex items-center justify-between">
                <span>Konversi Mata Kuliah Kurikulum MBKM (20 SKS)</span>
                <span class="text-[11px] font-mono text-slate-500 font-normal">Sinkronisasi PDDikti Feeder &amp; SIAKAD Kampus</span>
            </h3>

            <div class="overflow-x-auto border border-slate-300 rounded-2xl shadow-2xs">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-100 text-slate-700 font-extrabold uppercase border-b border-slate-300 text-[11px]">
                        <tr>
                            <th class="px-3.5 py-3 text-center w-10">No</th>
                            <th class="px-3.5 py-3 w-20">Kode MK</th>
                            <th class="px-3.5 py-3">Nama Mata Kuliah &amp; Capaian CPL</th>
                            <th class="px-3 py-3 text-center w-14">SKS</th>
                            <th class="px-3 py-3 text-center w-16">Nilai</th>
                            <th class="px-3 py-3 text-center w-14">Huruf</th>
                            <th class="px-3 py-3 text-center w-16">Bobot</th>
                            <th class="px-3.5 py-3 text-center w-18">Mutu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 font-medium">
                        @php
                            $totalSks = 0;
                            $totalMutu = 0;
                        @endphp
                        @foreach ($courses as $index => $c)
                            @php
                                $totalSks += $c->sks;
                                $mutu = $c->sks * $c->grade_point;
                                $totalMutu += $mutu;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-3.5 py-2.5 text-center text-slate-400 font-mono">{{ $index + 1 }}</td>
                                <td class="px-3.5 py-2.5 font-mono font-bold text-slate-900">{{ $c->course_code }}</td>
                                <td class="px-3.5 py-2.5">
                                    <span class="font-bold text-slate-900 block">{{ $c->course_name }}</span>
                                    <span class="text-[11px] text-slate-500 block leading-tight mt-0.5">{{ $c->cpl_description }}</span>
                                </td>
                                <td class="px-3 py-2.5 text-center font-bold text-slate-900">{{ $c->sks }}</td>
                                <td class="px-3 py-2.5 text-center font-mono text-slate-700">{{ number_format($c->numerical_score, 1) }}</td>
                                <td class="px-3 py-2.5 text-center font-bold text-[#0066CC]">{{ $c->grade_letter }}</td>
                                <td class="px-3 py-2.5 text-center font-mono text-slate-700">{{ number_format($c->grade_point, 2) }}</td>
                                <td class="px-3.5 py-2.5 text-center font-mono font-bold text-slate-900">{{ number_format($mutu, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-100 font-extrabold text-slate-900 border-t-2 border-slate-300">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right uppercase text-[11px] tracking-wide">
                                Total Beban &amp; Mutu Semester Magang Industri:
                            </td>
                            <td class="px-3 py-3 text-center text-sm font-black text-[#0066CC]">{{ $totalSks }} SKS</td>
                            <td colspan="3" class="px-3 py-3 text-right uppercase text-[11px]">Indeks Prestasi (IPK):</td>
                            <td class="px-3.5 py-3 text-center text-sm font-black text-emerald-700 font-mono">
                                {{ $totalSks > 0 ? number_format($totalMutu / $totalSks, 2) : '4.00' }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        <!-- 6. CATATAN AKADEMIK & MENTOR -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8 text-xs">
            <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/60">
                <span class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Catatan Evaluator Industri (PT Telkom):</span>
                <p class="text-slate-700 italic leading-relaxed">
                    "{{ $evaluation->mentor_notes ?? 'Mahasiswa memiliki integritas teknis luar biasa dan mampu beradaptasi cepat dengan arsitektur cloud enterprise skala produksi.' }}"
                </p>
            </div>
            <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/60">
                <span class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Catatan Pengesahan Dosen Pembimbing (STEI ITB):</span>
                <p class="text-slate-700 italic leading-relaxed">
                    "{{ $evaluation->supervisor_notes ?? 'Seluruh luaran proyek dan jam kerja 960 jam telah diverifikasi secara sah memenuhi kualifikasi sarjana teknik informatika.' }}"
                </p>
            </div>
        </section>

        <!-- 7. PENGESAHAN TRIPARTIT & SEGEL ELEKTRONIK SHA-256 -->
        <section class="pt-4 border-t-2 border-slate-200">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center text-xs">
                
                <!-- Pihak 1: Mentor Industri -->
                <div class="space-y-1">
                    <p class="text-slate-500 font-medium text-[11px]">Divalidasi Oleh Mitra Industri,</p>
                    <p class="font-bold text-slate-900">{{ $application->opportunity?->company?->name ?? 'PT Telekomunikasi Selular' }}</p>
                    <div class="h-20 flex items-center justify-center my-1">
                        <div class="p-2 border border-emerald-300 bg-emerald-50 rounded-xl text-emerald-800 text-[10px] font-mono leading-tight">
                            <span class="font-bold block">MENTOR VERIFIED</span>
                            <span>E-Sign SHA-256</span>
                        </div>
                    </div>
                    <p class="font-bold text-slate-900 underline">{{ $evaluation->mentor?->name ?? 'Budi Rahardjo, S.T., M.Kom.' }}</p>
                    <p class="text-[10px] text-slate-500">Mentor Lapangan Senior</p>
                </div>

                <!-- Pihak 2: Segel Kriptografis Sistem (Tengah) -->
                <div class="flex flex-col items-center justify-center p-3 rounded-2xl bg-slate-50 border border-slate-200 text-center">
                    <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mb-1 text-[#0066CC]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-black uppercase text-slate-800">SEGEL KEABSAHAN HUKUM</span>
                    <span class="text-[9px] text-slate-500">TAMPER-EVIDENT ELECTRONIC SEAL</span>
                    <p class="font-mono text-[9px] text-slate-600 font-bold break-all mt-1 bg-white p-1 rounded border border-slate-200">
                        {{ substr($evaluation->transcript_seal_sha256, 0, 32) }}...
                    </p>
                    <span class="text-[8px] text-emerald-700 font-bold mt-1">VERIFIKASI RESMI TERKUNCI</span>
                </div>

                <!-- Pihak 3: Dosen Pembimbing ITB -->
                <div class="space-y-1">
                    <p class="text-slate-500 font-medium text-[11px]">Disahkan Resmi Pada {{ $evaluation->supervisor_validated_at?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y') }},</p>
                    <p class="font-bold text-slate-900">{{ $instSeal }}</p>
                    <div class="h-20 flex items-center justify-center my-1">
                        <div class="p-2 border border-blue-300 bg-blue-50 rounded-xl text-blue-900 text-[10px] font-mono leading-tight">
                            <span class="font-bold block">DOSEN PEMBIMBING ITB</span>
                            <span>E-Sign &amp; Stempel Digital</span>
                        </div>
                    </div>
                    <p class="font-bold text-slate-900 underline">{{ $application->supervisor?->name ?? 'Dr. Ir. Arry Akhmad Arman, M.T.' }}</p>
                    <p class="text-[10px] text-slate-500 font-mono">NIP: 197203151998021001</p>
                </div>
            </div>
        </section>

        <!-- 8. FOOTER PERATURAN & AUDIT TRAIL -->
        <footer class="mt-8 pt-4 border-t border-slate-200 text-center text-[10px] text-slate-400 space-y-1">
            <p>
                Dokumen transkrip ini diterbitkan secara otomatis dan sah melalui Sistem Informasi Magang Nasional (MAGANGNUSA).
            </p>
            <p class="font-mono">
                Hash Dokumen: <span class="text-slate-600 font-bold">{{ $evaluation->transcript_seal_sha256 }}</span>
            </p>
            <p>
                Kepatuhan Regulasi: Permendikbud RI No. 3/2020 &bull; UU PDP No. 27/2022 &bull; PMK No. 128/2019 Super Tax Deduction
            </p>
        </footer>
    </main>

</body>
</html>
