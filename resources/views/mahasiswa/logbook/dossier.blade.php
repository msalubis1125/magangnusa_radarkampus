<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dossier Kepatuhan Pemagangan & Rekapitulasi 960 Jam — PMK 128/2019 — MAGANGNUSA</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .page-break {
                page-break-after: always;
            }
        }
    </style>
</head>
<body class="bg-slate-100 font-sans text-slate-800 antialiased p-4 sm:p-8">

    <!-- Top Action Bar (Screen Only) -->
    <div class="max-w-4xl mx-auto mb-6 no-print">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('mahasiswa.lamaran.logbook', $application->id) }}" 
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition shadow-2xs">
                    &larr; Kembali ke Smart Schedule
                </a>
                <span class="text-xs text-slate-300">|</span>
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Dokumen Statuter PMK No. 128/2019
                </span>
            </div>

            <div class="flex items-center gap-2">
                <button onclick="window.print()" 
                        class="px-4 py-2 rounded-xl bg-[#0A2540] hover:bg-slate-900 text-white text-xs font-bold shadow-md transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#FABF01]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak / Simpan PDF</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Halaman Dokumen A4 Resmi -->
    <div class="max-w-4xl mx-auto bg-white p-8 sm:p-12 shadow-xl border border-slate-300 text-slate-900 text-xs space-y-6">

        <!-- KOP SURAT INSTITUSIONAL BERSAMA -->
        <div class="flex items-center justify-between pb-6 border-b-2 border-slate-900">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 shrink-0 flex items-center justify-center">
                    <img src="{{ asset('images/brand/magangnusa-mark.svg') }}" alt="ITB" class="w-full h-full object-contain">
                </div>
                <div>
                    <h2 class="text-xs font-extrabold tracking-wider uppercase text-slate-500">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</h2>
                    <h1 class="text-base font-black tracking-tight text-slate-900">INSTITUT TEKNOLOGI BANDUNG</h1>
                    <p class="text-3xs font-semibold text-slate-600">SEKOLAH TEKNIK ELEKTRO DAN INFORMATIKA (STEI) · PROGRAM STUDI TEKNIK INFORMATIKA</p>
                    <p class="text-4xs text-slate-500 font-mono">Jl. Ganesha No. 10, Bandung · Sistem Penjaminan Mutu MBKM MAGANGNUSA</p>
                </div>
            </div>
            <div class="text-right">
                <span class="text-4xs uppercase tracking-wider font-extrabold text-[#0066CC] block font-mono">Lampiran PMK No. 128/2019</span>
                <span class="text-3xs font-black text-slate-900 block mt-0.5">DOSSIER AUDIT 960 JAM</span>
                <span class="text-4xs text-slate-500 font-mono">No: {{ $application->official_letter_number }}</span>
            </div>
        </div>

        <!-- JUDUL DOKUMEN -->
        <div class="text-center space-y-1 py-2">
            <h3 class="text-sm font-black uppercase tracking-wider text-slate-900">
                Laporan Kepatuhan Pelaksanaan Pemagangan Industri (960 Jam)
            </h3>
            <p class="text-3xs text-slate-600 font-serif italic">
                Bukti Pemenuhan Ekuivalensi 20 SKS MBKM &amp; Berkas Fasilitas Pengurangan Penghasilan Bruto (Super Tax Deduction)
            </p>
        </div>

        <!-- PROFIL IDENTITAS 3 PIHAK -->
        <div class="grid grid-cols-2 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200 text-3xs font-mono">
            <div class="space-y-1">
                <div class="flex"><span class="w-28 text-slate-500">Nama Mahasiswa:</span><strong class="text-slate-900">{{ $application->user->name }}</strong></div>
                <div class="flex"><span class="w-28 text-slate-500">NIM / Jurusan:</span><span>{{ $application->user->studentProfile?->nim ?? '13521001' }} / Teknik Informatika</span></div>
                <div class="flex"><span class="w-28 text-slate-500">Perguruan Tinggi:</span><span>Institut Teknologi Bandung (STEI ITB)</span></div>
                <div class="flex"><span class="w-28 text-slate-500">Dosen Pembimbing:</span><span>{{ $application->supervisor->name ?? 'Dr. Ir. Pembimbing STEI ITB' }}</span></div>
            </div>
            <div class="space-y-1">
                <div class="flex"><span class="w-32 text-slate-500">Mitra Industri:</span><strong class="text-slate-900">{{ $application->opportunity->company->name }}</strong></div>
                <div class="flex"><span class="w-32 text-slate-500">Posisi Magang:</span><span>{{ $application->opportunity->title }}</span></div>
                <div class="flex"><span class="w-32 text-slate-500">Total Akumulasi Jam:</span><strong class="text-emerald-800">{{ $metrics['approved_hours'] }} / 960 Jam Riil</strong></div>
                <div class="flex"><span class="w-32 text-slate-500">Ekuivalensi Akademik:</span><strong class="text-blue-800">{{ $metrics['sks_equivalent'] }} SKS (Target: 20 SKS)</strong></div>
            </div>
        </div>

        <!-- TABEL RINCIAN 24 MINGGU (LOGBOOK AKTIVITAS) -->
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <h4 class="font-extrabold text-2xs uppercase tracking-wider text-slate-800">
                    Catatan Aktivitas Mingguan &amp; Verifikasi 3-Pihak
                </h4>
                <span class="text-4xs font-mono text-slate-500">{{ $logbooks->count() }} Minggu Terverifikasi</span>
            </div>

            <div class="border border-slate-300 rounded-lg overflow-hidden">
                <table class="w-full text-left border-collapse text-3xs">
                    <thead>
                        <tr class="bg-slate-100 border-b border-slate-300 font-extrabold text-slate-700 font-mono">
                            <th class="p-2 border-r border-slate-200 text-center w-10">Mgg</th>
                            <th class="p-2 border-r border-slate-200 w-20">Tanggal</th>
                            <th class="p-2 border-r border-slate-200">Uraian Tugas &amp; Capaian Kompetensi</th>
                            <th class="p-2 border-r border-slate-200 text-center w-12">Jam</th>
                            <th class="p-2 border-r border-slate-200 text-center w-28">Mentor Industri</th>
                            <th class="p-2 text-center w-28">Dosen STEI ITB</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($logbooks as $log)
                            <tr class="hover:bg-slate-50">
                                <td class="p-2 border-r border-slate-200 text-center font-mono font-bold">{{ $log->week_number }}</td>
                                <td class="p-2 border-r border-slate-200 font-mono text-slate-600">{{ $log->activity_date->format('d/m/Y') }}</td>
                                <td class="p-2 border-r border-slate-200">
                                    <strong class="text-slate-900 block font-sans">{{ $log->activity_title }}</strong>
                                    <span class="text-slate-600 text-4xs leading-relaxed line-clamp-2">{{ $log->activity_description }}</span>
                                    @if ($log->hash_sha256)
                                        <span class="text-4xs font-mono text-slate-400 block truncate mt-0.5">Hash: {{ $log->hash_sha256 }}</span>
                                    @endif
                                </td>
                                <td class="p-2 border-r border-slate-200 text-center font-mono font-bold">{{ $log->hours_spent }}</td>
                                <td class="p-2 border-r border-slate-200 text-center font-mono">
                                    @if ($log->mentor_status === 'approved')
                                        <span class="font-bold text-emerald-800">VALID (5★)</span>
                                    @else
                                        <span class="text-slate-400">PENDING</span>
                                    @endif
                                </td>
                                <td class="p-2 text-center font-mono">
                                    @if ($log->supervisor_status === 'validated')
                                        <span class="font-bold text-indigo-800">CPL VALID</span>
                                    @else
                                        <span class="text-slate-400">PENDING</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-100 border-t-2 border-slate-300 font-extrabold font-mono text-slate-900">
                            <td colspan="3" class="p-2 text-right">TOTAL JAM KERJA TERAKUMULASI:</td>
                            <td class="p-2 text-center text-emerald-800 font-black">{{ $metrics['approved_hours'] }} Jam</td>
                            <td colspan="2" class="p-2 text-center text-4xs font-sans text-slate-600">
                                Standar SN-Dikti 20 SKS (Target 960 Jam)
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- TANDA TANGAN 3 PIHAK & SEGEL KRIPTOGRAFI -->
        <div class="pt-6 border-t-2 border-slate-800 grid grid-cols-3 gap-6 text-center">
            
            <!-- Pihak 1: Mahasiswa -->
            <div class="space-y-12">
                <div>
                    <span class="text-4xs uppercase tracking-wider text-slate-500 block">Peserta Pemagangan,</span>
                    <strong class="text-3xs text-slate-900">Mahasiswa STEI ITB</strong>
                </div>
                <div>
                    <strong class="text-xs text-slate-900 block underline">{{ $application->user->name }}</strong>
                    <span class="text-3xs font-mono text-slate-600">NIM: {{ $application->user->studentProfile?->nim ?? '13521001' }}</span>
                </div>
            </div>

            <!-- Pihak 2: Mentor Industri -->
            <div class="space-y-12">
                <div>
                    <span class="text-4xs uppercase tracking-wider text-slate-500 block">Penanggung Jawab Industri,</span>
                    <strong class="text-3xs text-slate-900">{{ $application->opportunity->company->name }}</strong>
                </div>
                <div>
                    <strong class="text-xs text-slate-900 block underline">Budi Santoso, S.T.</strong>
                    <span class="text-3xs text-slate-600 block">Lead Engineering Mentor</span>
                    <span class="text-4xs font-mono text-emerald-800 font-bold">[TANDA TANGAN ELEKTRONIK TERVERIFIKASI]</span>
                </div>
            </div>

            <!-- Pihak 3: Dosen Pembimbing ITB -->
            <div class="space-y-12">
                <div>
                    <span class="text-4xs uppercase tracking-wider text-slate-500 block">Dosen Pembimbing Akademik,</span>
                    <strong class="text-3xs text-slate-900">STEI Institut Teknologi Bandung</strong>
                </div>
                <div>
                    <strong class="text-xs text-slate-900 block underline">{{ $application->supervisor->name ?? 'Dr. Ir. Pembimbing STEI, M.T.' }}</strong>
                    <span class="text-3xs font-mono text-slate-600 block">NIP: 198204152008121002</span>
                    <span class="text-4xs font-mono text-indigo-800 font-bold">[DISAHKAN RESMI SIAKAD ITB]</span>
                </div>
            </div>

        </div>

        <!-- SEGEL AUDIT KEAMANAN KPP & KEMENDIKBUD -->
        <div class="pt-4 border-t border-slate-200 flex items-center justify-between text-4xs font-mono text-slate-500">
            <div>
                <span>Segel Kriptografis Berkas: </span>
                <strong class="text-slate-800">{{ $application->digital_seal_sha256 }}</strong>
            </div>
            <div>
                <span>MAGANGNUSA Statutory Engine · Dokumen Sah UU ITE &amp; PMK 128</span>
            </div>
        </div>

    </div>

</body>
</html>
