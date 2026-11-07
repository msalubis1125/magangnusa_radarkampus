<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Logbook 960 Jam — Dosen Pembimbing STEI ITB — MAGANGNUSA</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 font-sans text-slate-800 antialiased p-4 sm:p-8">

    <div class="max-w-5xl mx-auto space-y-6">

        <!-- Top Navigation -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    &larr; Beranda MAGANGNUSA
                </a>
                <a href="{{ route('surat.tugas', $token) }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    📄 Lihat Surat Tugas Resmi
                </a>
                <a href="{{ route('dosen.evaluasi', $token) }}" class="px-3 py-1.5 rounded-lg border border-purple-200 bg-purple-50 text-xs font-bold text-purple-700 hover:bg-purple-100 transition">
                    ⭐ Evaluasi Akhir 360° (Gate 5) &rarr;
                </a>
            </div>
            <span class="text-xs font-bold text-indigo-900 bg-indigo-50 px-3 py-1 rounded-full border border-indigo-200">
                Portal Supervisi Dosen Pembimbing ITB
            </span>
        </div>

        @if (session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Header Profil Mahasiswa Bimbingan -->
        <div class="bg-[#022B5E] text-white p-6 sm:p-8 rounded-3xl shadow-xl space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-4xs uppercase tracking-wider font-extrabold text-[#FABF01] bg-[#FABF01]/10 px-2.5 py-1 rounded border border-[#FABF01]/30">
                    Pengawasan Akademik MBKM 20 SKS
                </span>
                <span class="text-xs font-mono text-slate-300">Surat: {{ $application->official_letter_number }}</span>
            </div>

            <div>
                <h1 class="text-xl sm:text-2xl font-black text-white tracking-tight">
                    Logbook 960 Jam: {{ $application->user->name }} (NIM: {{ $application->user->studentProfile?->nim ?? '13521001' }})
                </h1>
                <p class="text-xs text-slate-300 mt-1">
                    Mitra Industri: <strong>{{ $application->opportunity->company->name }}</strong> · Posisi: {{ $application->opportunity->title }}
                </p>
            </div>

            <div class="pt-4 border-t border-white/10 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs font-mono">
                <div>
                    <span class="text-4xs uppercase text-slate-400 block font-sans">Jam Terverifikasi Mentor:</span>
                    <strong class="text-emerald-400 text-sm">{{ $metrics['approved_hours'] }} / 960 Jam</strong>
                </div>
                <div>
                    <span class="text-4xs uppercase text-slate-400 block font-sans">Jam Divalidasi Dosen:</span>
                    <strong class="text-blue-300 text-sm">{{ $metrics['validated_hours'] }} Jam</strong>
                </div>
                <div>
                    <span class="text-4xs uppercase text-slate-400 block font-sans">Ekuivalensi SKS:</span>
                    <strong class="text-white text-sm">{{ $metrics['sks_equivalent'] }} SKS</strong>
                </div>
                <div>
                    <span class="text-4xs uppercase text-slate-400 block font-sans">Status Ritme:</span>
                    <strong class="text-[#FABF01] text-sm">{{ $metrics['rhythm_status'] }}</strong>
                </div>
            </div>
        </div>

        <!-- Feed Logbook & Validasi CPL -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-black text-slate-900 uppercase tracking-wider">
                        Validasi Ketercapaian Capaian Pembelajaran Lulusan (CPL)
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Dosen pembimbing memvalidasi kesesuaian aktivitas industri dengan kurikulum STEI ITB.</p>
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @foreach ($logbooks as $log)
                    <div class="p-6 hover:bg-slate-50 transition space-y-3">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-3xs font-mono font-bold bg-slate-900 text-white">
                                    Minggu {{ $log->week_number }}
                                </span>
                                <span class="text-xs font-mono text-slate-600">{{ $log->activity_date->format('d M Y') }}</span>
                                <span class="text-3xs font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                    {{ $log->hours_spent }} Jam (Mentor: {{ str_repeat('⭐', $log->mentor_rating ?? 5) }})
                                </span>
                            </div>

                            <div>
                                @if ($log->supervisor_status === 'validated')
                                    <span class="px-3 py-1 rounded-full text-3xs font-extrabold bg-indigo-100 text-indigo-900 border border-indigo-300">
                                        ✓ CPL Akademik Tervalidasi
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('dosen.logbook.validate', [$token, $log->id]) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-3xs shadow-xs transition">
                                            + Validasi CPL Sekarang
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <div>
                            <h3 class="text-xs sm:text-sm font-black text-slate-900">{{ $log->activity_title }}</h3>
                            <p class="text-xs text-slate-600 leading-relaxed mt-0.5">{{ $log->activity_description }}</p>
                        </div>

                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-3xs flex items-center justify-between text-slate-600">
                            <div>
                                <span class="font-bold text-slate-800">Catatan Mentor Industri:</span>
                                <span>{{ $log->mentor_feedback ?? 'Disetujui mentor.' }}</span>
                            </div>
                            @if ($log->artifact_url)
                                <a href="{{ $log->artifact_url }}" target="_blank" class="text-blue-600 hover:underline font-bold shrink-0">
                                    Lihat Artefak &rarr;
                                </a>
                            @endif
                        </div>

                        @if ($log->supervisor_feedback)
                            <div class="p-2.5 rounded-xl bg-indigo-50/70 border border-indigo-200 text-3xs text-indigo-900">
                                <span class="font-bold">Catatan Dosen STEI ITB:</span> {{ $log->supervisor_feedback }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</body>
</html>
