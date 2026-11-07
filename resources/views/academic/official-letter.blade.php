<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Tugas Magang Industri — {{ $application->user->name }} ({{ $application->user->studentProfile?->nim ?? '13521001' }})</title>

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
            .print-border {
                border-color: #000 !important;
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
                    @elseif (auth()->user()->isDosen())
                        <a href="{{ route('dosen.logbook', $token) }}" 
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-indigo-200 bg-indigo-50 text-xs font-bold text-indigo-700 hover:bg-indigo-100 transition">
                            Validasi Logbook (960 Jam)
                        </a>
                    @elseif (auth()->user()->isAdminSistem())
                        <a href="{{ route('admin-sistem.integrasi') }}" 
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                            Konsol Integrasi
                        </a>
                    @endif
                @endauth
                <span class="text-xs text-slate-300 hidden sm:inline">|</span>
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Dokumen Sah &amp; Terverifikasi Digital
                </span>
            </div>

            <div class="flex items-center gap-2">
                <button onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan publik verifikasi surat tugas berhasil disalin!');"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
                    📋 Salin Tautan Verifikasi
                </button>
                <button onclick="window.print()" 
                        class="px-4 py-2 rounded-xl bg-brand-navy-900 hover:bg-brand-navy-950 text-white text-xs font-bold shadow-md shadow-brand-navy-950/20 transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-brand-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak / Unduh PDF</span>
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

    <!-- Official Paper Container -->
    <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-lg border border-slate-200 p-8 sm:p-12 text-slate-900 relative">
        @php
            $studentProfile = $application->user->studentProfile;
            $program = $studentProfile?->program;
            $institution = $program?->institution;

            $institutionCode = $institution?->code ?? 'ITB';
            $institutionName = $institution?->clean_name ?? 'Institut Teknologi Bandung';
            $facultySeal = $institution?->official_seal_text ?? ($program?->faculty ?? 'SEKOLAH TEKNIK ELEKTRO DAN INFORMATIKA (STEI)');
            $address = $institution?->address ?? 'Jl. Ganesha No. 10, Bandung 40132 Jawa Barat — Indonesia';
            $website = $institution?->website ?? 'https://itb.ac.id';
            $email = $institution?->contact_email ?? 'stei@itb.ac.id';
            $logoUrl = $institution?->logo_url ?? asset('images/academic/itb.svg');
            $rectorRef = $institution?->rector_sk_reference ?? 'Peraturan Rektor ITB No. 12/IT1.A/PER/2024';
        @endphp
        
        <!-- Watermark E-Signature Dinamis Kampus -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-[0.03] select-none">
            <span class="text-9xl font-black text-slate-900 transform -rotate-12 tracking-widest">{{ $institutionCode }} VALID</span>
        </div>

        <!-- KOP SURAT RESMI INSTITUSI AKADEMIK & MAGANGNUSA -->
        <div class="flex items-center justify-between gap-6 pb-6 border-b-4 border-double border-slate-900">
            <div class="flex items-center gap-5">
                <!-- Lambang Universitas Dinamis -->
                <div class="w-20 h-20 rounded-2xl bg-white p-1 border-2 border-slate-900/10 shadow-sm shrink-0 flex items-center justify-center overflow-hidden">
                    <img src="{{ $logoUrl }}" alt="{{ $institutionName }}" class="w-full h-full object-contain">
                </div>
                
                <div class="text-center sm:text-left">
                    <h3 class="text-xs uppercase tracking-widest font-extrabold text-slate-600">
                        Kementerian Pendidikan Tinggi, Sains, dan Teknologi
                    </h3>
                    <h1 class="text-lg sm:text-xl font-black text-slate-950 uppercase tracking-tight">
                        {{ strtoupper($institutionName) }}
                    </h1>
                    <h2 class="text-sm sm:text-base font-extrabold text-brand-navy-900 uppercase">
                        {{ strtoupper($facultySeal) }}
                    </h2>
                    <p class="text-2xs text-slate-500 mt-1 leading-snug">
                        {{ $address }}<br>
                        Website: <a href="{{ $website }}" target="_blank" class="text-brand-navy-800 underline">{{ $website }}</a> · Pos-el: {{ $email }} · Sistem MAGANGNUSA
                    </p>
                </div>
            </div>

            <!-- Logo Mark MAGANGNUSA Penjamin Mutu MBKM -->
            <div class="hidden sm:flex flex-col items-end shrink-0 pl-4 border-l border-slate-200">
                <div class="w-14 h-14 rounded-2xl bg-white p-1 border border-slate-200 shadow-xs flex items-center justify-center">
                    <img src="{{ asset('images/brand/logo-mark.png') }}" alt="MAGANGNUSA" class="w-full h-full object-contain">
                </div>
                <span class="text-4xs font-black uppercase tracking-wider text-brand-navy-900 mt-1.5">MAGANG<span class="text-brand-teal-600">NUSA</span></span>
                <span class="text-4xs font-mono text-slate-400">Verifikasi MBKM</span>
            </div>
        </div>

        <!-- Nomor & Perihal Surat -->
        <div class="mt-8 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between text-xs gap-2">
                <div class="space-y-1">
                    <p><span class="inline-block w-24 text-slate-500 font-semibold">Nomor</span>: <strong class="font-mono text-slate-950">{{ $application->official_letter_number ?? 'No. 342/IT1.C01/PP/2026' }}</strong></p>
                    <p><span class="inline-block w-24 text-slate-500 font-semibold">Lampiran</span>: 1 (Satu) Berkas Rencana & Jadwal Magang AI</p>
                    <p><span class="inline-block w-24 text-slate-500 font-semibold">Perihal</span>: <strong class="text-slate-950 underline decoration-indigo-300">Surat Tugas dan Rekomendasi Magang Industri (20 SKS MBKM)</strong></p>
                </div>
                <div class="text-right text-slate-600">
                    <p>Bandung, {{ $application->supervisor_approved_at ? $application->supervisor_approved_at->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}</p>
                </div>
            </div>

            <!-- Kepada Yth -->
            <div class="pt-4 text-xs space-y-1">
                <p>Kepada Yang Terhormat,</p>
                <p class="font-extrabold text-slate-950">{{ $application->opportunity->company->name }}</p>
                <p class="text-slate-600">Divisi Talent Acquisition / Human Capital Management</p>
                <p class="text-slate-600">{{ $application->opportunity->company->address ?? 'Indonesia' }}</p>
            </div>
        </div>

        <!-- Isi Surat -->
        <div class="mt-6 text-xs text-slate-800 leading-relaxed space-y-4">
            <p>
                Dengan hormat,
            </p>
            <p class="text-justify">
                Pimpinan {{ $facultySeal }} {{ $institutionName }} dengan ini menerangkan dan menugaskan mahasiswa di bawah ini untuk melaksanakan kegiatan <strong>Program Magang Industri Merdeka Belajar Kampus Merdeka (MBKM)</strong> yang telah disetujui ekuivalensinya sebesar <strong>20 SKS (960 jam kerja)</strong>:
            </p>

            <!-- Tabel Identitas Mahasiswa -->
            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 space-y-2">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div>
                        <span class="text-slate-400 font-medium block text-3xs uppercase">Nama Lengkap Mahasiswa</span>
                        <span class="font-extrabold text-slate-900 text-sm">{{ $application->user->name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-medium block text-3xs uppercase">Nomor Induk Mahasiswa (NIM ITB)</span>
                        <span class="font-mono font-bold text-slate-900">{{ $application->user->studentProfile?->nim ?? '13521001' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-medium block text-3xs uppercase">Program Studi / Jalur</span>
                        <span class="font-bold text-slate-900">{{ $application->user->studentProfile?->program?->name ?? 'Teknik Informatika (S1)' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-medium block text-3xs uppercase">Pos-el Akademik Resmi</span>
                        <span class="font-mono text-indigo-700 font-semibold">{{ $application->user->email }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-medium block text-3xs uppercase">Capaian Akademik</span>
                        <span class="font-medium text-slate-800">
                            Semester {{ $application->user->studentProfile?->semester ?? 5 }} · SKS Lulus: <strong>{{ $application->user->studentProfile?->sks_completed ?? 94 }}</strong> · IPK: <strong class="text-emerald-700">{{ number_format($application->user->studentProfile?->gpa ?? 3.45, 2) }}</strong>
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-medium block text-3xs uppercase">Perusahaan Mitra & Posisi</span>
                        <span class="font-bold text-slate-900">{{ $application->opportunity->title }} — {{ $application->opportunity->company->name }}</span>
                    </div>
                </div>
            </div>

            <p class="text-justify">
                Kegiatan magang ini dilaksanakan selama <strong>24 minggu (6 bulan)</strong> terhitung sejak jadwal yang disepakati bersama pihak mitra industri. Segala kegiatan teknis, logbook harian, dan capaian pembelajaran mahasiswa disupervisi langsung oleh Dosen Pembimbing Akademik STEI ITB bersama Mentor Lapangan dari {{ $application->opportunity->company->name }}.
            </p>

            <!-- Lampiran Rencana Jadwal AI -->
            <div class="pt-2 space-y-3">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-4 bg-indigo-700 rounded-full"></span>
                    <h4 class="font-extrabold text-slate-900 text-xs uppercase tracking-wider">
                        Rencana & Runtutan Milestone Magang (Hasil Audit AI Scheduler MBKM 20 SKS)
                    </h4>
                </div>

                @if ($application->schedule_ai_summary)
                    <p class="text-2xs text-slate-600 bg-slate-50 p-3 rounded-xl border border-slate-200 italic">
                        "{{ $application->schedule_ai_summary }}"
                    </p>
                @endif

                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left border-collapse text-2xs">
                        <thead>
                            <tr class="bg-slate-100 text-slate-700 font-bold border-b border-slate-200">
                                <th class="p-2.5 w-24">Minggu Ke-</th>
                                <th class="p-2.5">Fase & Aktivitas Pembelajaran</th>
                                <th class="p-2.5">Target Luaran / Deliverables</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @if (is_array($application->schedule_milestones) && count($application->schedule_milestones) > 0)
                                @foreach ($application->schedule_milestones as $ms)
                                    <tr class="hover:bg-slate-50/50">
                                        <td class="p-2.5 font-mono font-bold text-slate-900 align-top">{{ $ms['weeks'] ?? '-' }}</td>
                                        <td class="p-2.5 align-top">
                                            <strong class="text-slate-900 block">{{ $ms['phase'] ?? '-' }}</strong>
                                            <span class="text-slate-600 mt-0.5 block leading-normal">{{ $ms['activities'] ?? '-' }}</span>
                                        </td>
                                        <td class="p-2.5 font-semibold text-indigo-900 align-top">{{ $ms['deliverables'] ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3" class="p-3 text-center text-slate-400 italic">Jadwal standar 24 minggu MBKM 20 SKS.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Arahan Dosen Pembimbing -->
            <div class="p-3.5 rounded-xl bg-indigo-50/50 border border-indigo-200 text-2xs space-y-1">
                <span class="text-3xs uppercase font-extrabold text-indigo-800 tracking-wider">Catatan Pengesahan Dosen Pembimbing ITB</span>
                <p class="text-slate-700 italic">"{{ $application->supervisor_notes ?? 'Disetujui untuk ekuivalensi 20 SKS MBKM Magang Industri.' }}"</p>
            </div>

            <p class="text-justify pt-2">
                Demikian surat tugas ini diterbitkan untuk dipergunakan sebagaimana mestinya dengan penuh rasa tanggung jawab demi kelancaran kolaborasi pendidikan tinggi dan industri nasional.
            </p>
        </div>

        <!-- Kolom Pengesahan & Tanda Tangan Digital -->
        <div class="mt-8 pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-6">
            <!-- QR Code & Digital Verification Proof with SHA-256 Seal -->
            <div class="p-3.5 rounded-2xl border-2 border-dashed border-emerald-500/70 bg-emerald-50/50 max-w-md flex flex-col gap-2.5">
                <div class="flex items-center gap-3">
                    <div class="w-16 h-16 bg-white p-1 rounded-xl border border-emerald-300 shrink-0 flex flex-col items-center justify-center text-center shadow-2xs">
                        <!-- SVG QR Code Icon Graphic -->
                        <svg class="w-12 h-12 text-slate-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                            <path d="M7 7h.01M17 7h.01M7 17h.01M17 17h.01"></path>
                        </svg>
                        <span class="text-4xs font-mono font-bold text-slate-600">{{ $institutionCode }}</span>
                    </div>
                    <div class="text-3xs text-slate-700 leading-tight">
                        <span class="font-black text-emerald-900 block mb-0.5 tracking-tight flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            TANDA TANGAN DIGITAL TERVERIFIKASI
                        </span>
                        <span class="text-4xs font-bold text-emerald-800 uppercase tracking-wider block mb-1">
                            SEGEL DIGITAL KRIPTOGRAFIS SHA-256
                        </span>
                        <p class="text-slate-600">Dokumen ditandatangani secara elektronik berdasar UU ITE No. 11/2008, PP 71/2019 & {{ $rectorRef }}.</p>
                        <p class="font-mono text-4xs text-slate-500 mt-1">Token: <span class="font-bold text-slate-800">{{ $application->verification_token }}</span></p>
                    </div>
                </div>

                <!-- SHA-256 Hash Display (Tamper-Evident Ledger Seal) -->
                @php
                    $sealHash = $application->digital_seal_sha256 ?: hash('sha256', $application->id . '|' . $application->official_letter_number . '|' . ($application->user->studentProfile?->nim ?? 'NIM') . '|' . config('app.key'));
                @endphp
                <div class="pt-2 border-t border-emerald-200/80 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <span class="text-4xs uppercase tracking-wider text-emerald-800 font-extrabold block">Fingerprint Audit SHA-256:</span>
                        <code class="text-4xs font-mono text-slate-800 block truncate font-bold select-all" title="{{ $sealHash }}">
                            {{ $sealHash }}
                        </code>
                    </div>
                    <button type="button" 
                            onclick="navigator.clipboard.writeText('{{ $sealHash }}'); alert('Fingerprint segel SHA-256 berhasil disalin ke clipboard!');"
                            class="shrink-0 px-2 py-1 rounded bg-white hover:bg-emerald-100 text-emerald-800 border border-emerald-300 text-4xs font-bold transition"
                            title="Salin Hash SHA-256">
                        Salin
                    </button>
                </div>
            </div>

            <!-- Tanda Tangan Pembimbing -->
            <div class="text-center sm:text-right space-y-1">
                <p class="text-2xs text-slate-600">An. Dekan / Pimpinan {{ $institutionCode }},</p>
                <p class="text-2xs font-bold text-slate-800">Dosen Pembimbing Akademik Magang</p>
                
                <div class="py-4">
                    <span class="inline-block px-3 py-1 bg-emerald-100 text-emerald-950 font-bold text-3xs font-mono rounded border border-emerald-300">
                        [DIGITALLY SIGNED VIA MAGANGNUSA]
                    </span>
                </div>

                <p class="text-xs font-extrabold text-slate-950 underline">
                    {{ $application->supervisor?->name ?? 'Dr. Eng. Dosen Pembimbing, S.T., M.T.' }}
                </p>
                <p class="text-2xs text-slate-500 font-mono">NIP. 198008172005011002 · {{ $institutionCode }}</p>
            </div>
        </div>

        <!-- Footer Verification Link -->
        <div class="mt-8 pt-4 border-t border-slate-100 text-center text-3xs text-slate-400 font-mono">
            Verifikasi keaslian surat: {{ route('surat.tugas', $application->verification_token) }}
        </div>

    </div>

</body>
</html>
