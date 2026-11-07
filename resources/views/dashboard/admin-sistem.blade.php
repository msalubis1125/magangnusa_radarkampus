<x-app-layout title="Dashboard Admin Sistem — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- BENTO HERO SECTION: CENTRAL PLATFORM GOVERNANCE COCKPIT -->
        <div class="relative overflow-hidden rounded-3xl bg-linear-to-br from-slate-950 via-brand-navy-950 to-brand-navy-900 border border-brand-navy-800 text-white p-6 sm:p-8 shadow-xl shadow-brand-navy-950/20">
            <!-- Background Glow & Grid Accents -->
            <div class="absolute -top-24 -right-24 w-80 h-80 bg-brand-corporate-500/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-brand-teal-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-3xs font-extrabold uppercase tracking-wider bg-brand-navy-800/90 text-brand-teal-300 border border-brand-navy-700">
                            <span class="w-2 h-2 rounded-full bg-brand-teal-400 animate-pulse"></span>
                            Peran: {{ $user->role_label }}
                        </span>
                        <span class="text-3xs bg-brand-gold-500/20 text-brand-gold-300 border border-brand-gold-500/40 font-bold px-2.5 py-0.5 rounded-full">
                            DATA SIMULASI
                        </span>
                        <span class="text-3xs bg-white/10 text-slate-300 border border-white/15 font-mono px-2.5 py-0.5 rounded-full">
                            Platform-Wide Governance
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-brand-navy-800 border border-brand-navy-700 flex items-center justify-center text-brand-gold-400 font-extrabold text-lg shadow-inner">
                            🛡️
                        </div>
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">{{ $user->name }}</h1>
                            <p class="text-xs text-slate-300 font-mono mt-0.5">{{ $user->email }} · {{ $user->phone }}</p>
                        </div>
                    </div>
                </div>

                <!-- Server Runtime Telemetry Badge -->
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md text-left lg:text-right space-y-1.5 max-w-sm">
                    <div class="flex items-center lg:justify-end gap-1.5 text-brand-teal-300 text-3xs font-extrabold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        <span>{{ $systemTelemetry['uptimeStatus'] }}</span>
                    </div>
                    <p class="font-mono text-2xs text-slate-300">
                        PHP {{ $systemTelemetry['phpVersion'] }} · Laravel v{{ $systemTelemetry['laravelVersion'] }}
                    </p>
                    <p class="font-mono text-3xs text-slate-400">
                        DB: {{ $systemTelemetry['dbDriver'] }} (SQLite SSOT) · {{ $systemTelemetry['serverTime'] }}
                    </p>
                    <div class="pt-1 flex items-center lg:justify-end gap-1.5">
                        <span class="text-4xs font-mono uppercase bg-emerald-500/20 text-emerald-300 px-2 py-0.5 rounded border border-emerald-500/30 font-bold">
                            ENV: {{ $systemTelemetry['environment'] }}
                        </span>
                        <span class="text-4xs font-mono uppercase bg-brand-teal-500/20 text-brand-teal-300 px-2 py-0.5 rounded border border-brand-teal-500/30 font-bold">
                            AUDIT LOG: AKTIF
                        </span>
                    </div>
                </div>
            </div>

            <!-- BENTO KPI TILES -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-8 pt-6 border-t border-white/10">
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs hover:bg-white/10 transition">
                    <div class="flex items-center justify-between">
                        <p class="text-3xs font-bold text-slate-300 uppercase tracking-wider">Total Akun Pengguna</p>
                        <span class="text-base">👥</span>
                    </div>
                    <p class="text-3xl font-black text-white mt-1">{{ $totalUsers }}</p>
                    <p class="text-4xs text-slate-300 mt-1">{{ $totalStudents }} Mahasiswa Terdata</p>
                </div>

                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs hover:bg-white/10 transition">
                    <div class="flex items-center justify-between">
                        <p class="text-3xs font-bold text-slate-300 uppercase tracking-wider">Institusi Kampus</p>
                        <span class="text-base">🏛️</span>
                    </div>
                    <p class="text-3xl font-black text-brand-teal-300 mt-1">{{ $totalInstitutions }}</p>
                    <p class="text-4xs text-brand-teal-200 mt-1">{{ $totalPrograms }} Program Studi MBKM</p>
                </div>

                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs hover:bg-white/10 transition">
                    <div class="flex items-center justify-between">
                        <p class="text-3xs font-bold text-slate-300 uppercase tracking-wider">Mitra Industri</p>
                        <span class="text-base">🏢</span>
                    </div>
                    <p class="text-3xl font-black text-brand-corporate-300 mt-1">{{ $totalCompanies }}</p>
                    <p class="text-4xs text-brand-corporate-200 mt-1">{{ $totalOpportunities }} Lowongan Magang</p>
                </div>

                <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs hover:bg-white/10 transition">
                    <div class="flex items-center justify-between">
                        <p class="text-3xs font-bold text-slate-300 uppercase tracking-wider">Aktivitas Audit Trail</p>
                        <span class="text-base">📋</span>
                    </div>
                    <p class="text-3xl font-black text-brand-gold-300 mt-1">{{ $totalAuditLogs }}</p>
                    <p class="text-4xs text-brand-gold-200 mt-1">Integritas UU ITE Terpantau</p>
                </div>
            </div>
        </div>

        <!-- SECTION 2: GRAFIK SISTEM VISUAL & ANALITIK EKSEKUTIF -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- GRAFIK 1: FUNNEL PIPELINE KONVERSI MAGANG MBKM 20 SKS (8 KOLOM) -->
            <div class="lg:col-span-8 bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-xs space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-4 rounded-full bg-brand-navy-900"></span>
                            <h2 class="text-base font-black text-slate-900 tracking-tight">Grafik Funnel Konversi Lamaran MBKM Nasional</h2>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">Pantauan alur seleksi mahasiswa dari tahap katalog hingga terbit surat tugas resmi.</p>
                    </div>
                    <span class="text-3xs font-mono font-bold bg-slate-100 text-slate-700 px-2.5 py-1 rounded-full border border-slate-200 self-start sm:self-auto">
                        Total Entri: {{ array_sum($pipelineFunnel) }}
                    </span>
                </div>

                <!-- Bento Visual Funnel Bars -->
                <div class="space-y-3.5">
                    @php
                        $maxVal = max(array_values($pipelineFunnel)) ?: 1;
                        $stages = [
                            ['key' => 'katalog', 'label' => '1. Katalog Peluang Aktif', 'count' => $pipelineFunnel['katalog'], 'color' => 'bg-slate-700', 'textColor' => 'text-slate-800'],
                            ['key' => 'saved', 'label' => '2. Disimpan / Bookmark Mahasiswa', 'count' => $pipelineFunnel['saved'], 'color' => 'bg-brand-navy-700', 'textColor' => 'text-brand-navy-800'],
                            ['key' => 'dicatat', 'label' => '3. Submit Lamaran Mandiri ke Mitra', 'count' => $pipelineFunnel['dicatat'], 'color' => 'bg-blue-600', 'textColor' => 'text-blue-700'],
                            ['key' => 'proses', 'label' => '4. Tahap Seleksi & Wawancara HR', 'count' => $pipelineFunnel['proses'], 'color' => 'bg-purple-600', 'textColor' => 'text-purple-700'],
                            ['key' => 'diterima', 'label' => '5. Diterima Perusahaan (Offering)', 'count' => $pipelineFunnel['diterima'], 'color' => 'bg-brand-teal-600', 'textColor' => 'text-brand-teal-700'],
                            ['key' => 'approved_dosen', 'label' => '6. Disahkan Dosen & Surat Tugas Sah', 'count' => $pipelineFunnel['approved_dosen'], 'color' => 'bg-emerald-600', 'textColor' => 'text-emerald-700'],
                            ['key' => 'selesai', 'label' => '7. Selesai Magang 20 SKS (960 Jam)', 'count' => $pipelineFunnel['selesai'], 'color' => 'bg-brand-gold-500', 'textColor' => 'text-amber-800'],
                        ];
                    @endphp

                    @foreach ($stages as $stage)
                        @php
                            $pct = round(($stage['count'] / $maxVal) * 100);
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-2xs mb-1 font-bold">
                                <span class="{{ $stage['textColor'] }} flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full {{ $stage['color'] }}"></span>
                                    {{ $stage['label'] }}
                                </span>
                                <span class="font-mono text-slate-800">{{ $stage['count'] }} berkas <span class="text-slate-400 font-normal">({{ $pct }}%)</span></span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden p-0.5 border border-slate-200/60">
                                <div class="{{ $stage['color'] }} h-2 rounded-full transition-all duration-700" style="width: {{ max($pct, 3) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 text-3xs text-slate-500 flex items-center justify-between">
                    <span>💡 <strong>Analisis Konversi:</strong> Surat tugas diterbitkan setelah mahasiswa diterima mitra industri dan diverifikasi oleh Dosen Pembimbing ITB/Kampus.</span>
                </div>
            </div>

            <!-- GRAFIK 2: SEKTOR INDUSTRI MITRA & KESEHATAN SISTEM (4 KOLOM) -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Sektor Industri Donut / Breakdown -->
                <div class="bg-white p-6 sm:p-7 rounded-3xl border border-slate-200 shadow-xs space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h3 class="text-sm font-black text-slate-900 tracking-tight">Sektor Industri Mitra</h3>
                        <p class="text-3xs text-slate-500">Distribusi bidang usaha mitra terverifikasi.</p>
                    </div>

                    <div class="space-y-3">
                        @php
                            $totalSectorCompanies = array_sum($industrySectors) ?: 1;
                            $sectorColors = ['bg-brand-navy-700', 'bg-brand-teal-600', 'bg-brand-corporate-600', 'bg-purple-600', 'bg-emerald-600', 'bg-amber-500'];
                            $i = 0;
                        @endphp
                        @forelse ($industrySectors as $sector => $count)
                            @php
                                $color = $sectorColors[$i % count($sectorColors)];
                                $secPct = round(($count / $totalSectorCompanies) * 100);
                                $i++;
                            @endphp
                            <div>
                                <div class="flex items-center justify-between text-3xs font-bold mb-1">
                                    <span class="text-slate-700 truncate max-w-[180px]">{{ $sector ?: 'Teknologi & Layanan' }}</span>
                                    <span class="font-mono text-slate-900">{{ $count }} mitra ({{ $secPct }}%)</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                    <div class="{{ $color }} h-2 rounded-full" style="width: {{ $secPct }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic">Belum ada data sektor industri.</p>
                        @endforelse
                    </div>
                </div>

                <!-- 1-Click Diagnostics / System Consistency Scanner -->
                <div class="bg-white p-6 sm:p-7 rounded-3xl border border-slate-200 shadow-xs space-y-3">
                    <div class="border-b border-slate-100 pb-2">
                        <h3 class="text-sm font-black text-slate-900 flex items-center gap-1.5">
                            <span>🔍</span>
                            <span>Audit Integritas Data Sistem</span>
                        </h3>
                        <p class="text-3xs text-slate-500">Pemindaian konsistensi regulasi 20 SKS.</p>
                    </div>

                    <div class="space-y-2 text-2xs">
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                            <span class="text-slate-700">Lowongan Kadaluarsa Aktif</span>
                            <span class="font-mono font-bold {{ $diagnostics['expiredActiveOpps'] > 0 ? 'text-amber-700 bg-amber-50 px-2 py-0.5 rounded' : 'text-emerald-700' }}">
                                {{ $diagnostics['expiredActiveOpps'] }} terdeteksi
                            </span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                            <span class="text-slate-700">Antrean Verifikasi Prodi</span>
                            <span class="font-mono font-bold {{ $diagnostics['pendingVerifications'] > 0 ? 'text-blue-700 bg-blue-50 px-2 py-0.5 rounded' : 'text-slate-600' }}">
                                {{ $diagnostics['pendingVerifications'] }} berkas
                            </span>
                        </div>
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                            <span class="text-slate-700">Mahasiswa Belum Petakan Prodi</span>
                            <span class="font-mono font-bold {{ $diagnostics['unlinkedStudents'] > 0 ? 'text-rose-700 bg-rose-50 px-2 py-0.5 rounded' : 'text-emerald-700' }}">
                                {{ $diagnostics['unlinkedStudents'] }} orang
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- SECTION 3: PENGAWASAN MULTI-UNIVERSITAS (DENGAN LOGO AKADEMIK RESMI) -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-4 rounded-full bg-brand-teal-600"></span>
                        <h2 class="text-lg font-black text-slate-900 tracking-tight">Matriks Tata Kelola Universitas & Perguruan Tinggi Terdaftar</h2>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Pemantauan akreditasi, integrasi logo resmi kampus, dan status kemitraan penjamin mutu MBKM.</p>
                </div>
                <span class="text-3xs font-extrabold px-3 py-1 bg-brand-teal-50 text-brand-teal-800 rounded-full border border-brand-teal-200">
                    {{ $institutionsList->count() }} Institusi Kampus
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/80 text-slate-700 text-3xs font-extrabold uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Lambang & Institusi</th>
                            <th class="px-6 py-4">Kode & Tipe</th>
                            <th class="px-6 py-4">Program Studi</th>
                            <th class="px-6 py-4">Mahasiswa Terdata</th>
                            <th class="px-6 py-4">Status Kemitraan</th>
                            <th class="px-6 py-4">Fakultas / Segel Surat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach ($institutionsList as $inst)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3.5">
                                        <!-- Logo Universitas Resmi -->
                                        <div class="w-11 h-11 rounded-2xl bg-white p-1 border border-slate-200 shrink-0 shadow-xs flex items-center justify-center overflow-hidden">
                                            @if ($inst->logo_url)
                                                <img src="{{ $inst->logo_url }}" alt="{{ $inst->clean_name }}" class="w-full h-full object-contain">
                                            @else
                                                <span class="font-black text-xs text-brand-navy-900">{{ $inst->initials }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-extrabold text-sm text-slate-900">{{ $inst->clean_name }}</p>
                                            <a href="{{ $inst->website }}" target="_blank" class="text-3xs text-brand-corporate-600 hover:underline">
                                                {{ $inst->website ?: 'https://kampus.ac.id' }}
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-mono font-bold text-2xs text-slate-800 bg-slate-100 px-2 py-0.5 rounded border border-slate-200 block w-fit mb-0.5">
                                        {{ $inst->code }}
                                    </span>
                                    <span class="text-3xs text-slate-400 capitalize">{{ $inst->type }}</span>
                                </td>
                                <td class="px-6 py-4 font-bold text-slate-800">
                                    {{ $inst->programs_count }} Prodi
                                </td>
                                <td class="px-6 py-4 font-bold text-slate-900">
                                    {{ $inst->total_students }} Orang
                                </td>
                                <td class="px-6 py-4">
                                    @if ($inst->partnership_status === 'terverifikasi')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-3xs font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> MoA / MoU Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-3xs font-extrabold bg-amber-100 text-amber-800 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Belum Terikat
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-2xs text-slate-600 max-w-xs">
                                    <span class="font-semibold text-slate-800 block truncate" title="{{ $inst->official_seal_text }}">
                                        {{ $inst->official_seal_text ?: 'Dekanat Fakultas Resmi' }}
                                    </span>
                                    <span class="text-4xs text-slate-400 font-mono block truncate" title="{{ $inst->rector_sk_reference }}">
                                        {{ $inst->rector_sk_reference ?: 'SK Rektor Berlaku' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SECTION 4: OBSERVABILITAS MESIN AI & MITRA INDUSTRI (2 KOLOM) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- AI Engine Telemetry Card -->
            <div class="p-6 sm:p-8 bg-white rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="w-10 h-10 rounded-2xl bg-purple-50 text-purple-700 border border-purple-200 flex items-center justify-center font-bold text-base shadow-xs">
                            🤖
                        </span>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Observabilitas Mesin Gemini AI</h3>
                            <p class="text-3xs text-slate-500">Audit beban AI Scheduler & Rule Extractor.</p>
                        </div>
                    </div>
                    <span class="text-3xs bg-purple-50 text-purple-700 border border-purple-200 font-extrabold px-2.5 py-0.5 rounded-full">
                        {{ $aiObservability['geminiStatus'] }}
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-3 text-center">
                    <div class="p-3 bg-purple-50/50 rounded-2xl border border-purple-100">
                        <span class="text-3xs text-purple-800 font-bold block uppercase">Milestone Audit</span>
                        <span class="text-xl font-black text-purple-950 mt-1 block">{{ $aiObservability['aiSchedulesCount'] }}</span>
                    </div>
                    <div class="p-3 bg-purple-50/50 rounded-2xl border border-purple-100">
                        <span class="text-3xs text-purple-800 font-bold block uppercase">Aturan Diekstrak</span>
                        <span class="text-xl font-black text-purple-950 mt-1 block">{{ $aiObservability['aiRulesCount'] }}</span>
                    </div>
                    <div class="p-3 bg-purple-50/50 rounded-2xl border border-purple-100">
                        <span class="text-3xs text-purple-800 font-bold block uppercase">Log Inferensi AI</span>
                        <span class="text-xl font-black text-purple-950 mt-1 block">{{ $aiObservability['aiAuditCount'] }}</span>
                    </div>
                </div>

                <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200 text-3xs text-slate-600 flex items-center justify-between font-mono">
                    <span>Model Aktif: <strong>{{ $aiObservability['activeModel'] }}</strong></span>
                    <span class="text-brand-teal-700 font-bold">Fallback Deterministik Siap</span>
                </div>
            </div>

            <!-- Mitra Industri Ringkas Card -->
            <div class="p-6 sm:p-8 bg-white rounded-3xl border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="w-10 h-10 rounded-2xl bg-brand-corporate-50 text-brand-corporate-700 border border-brand-corporate-200 flex items-center justify-center font-bold text-base shadow-xs">
                            🏢
                        </span>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Mitra Industri Terdaftar</h3>
                            <p class="text-3xs text-slate-500">Penyedia lowongan dan penyerapan kuota magang.</p>
                        </div>
                    </div>
                    <span class="text-3xs bg-brand-corporate-50 text-brand-corporate-700 border border-brand-corporate-200 font-extrabold px-2.5 py-0.5 rounded-full">
                        {{ $totalCompanies }} Perusahaan
                    </span>
                </div>

                <div class="divide-y divide-slate-100">
                    @foreach ($companiesList as $c)
                        <div class="py-2.5 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-extrabold text-slate-900 block">{{ $c->name }}</span>
                                <span class="text-3xs text-slate-400">{{ $c->industry ?: 'Teknologi' }}</span>
                            </div>
                            <span class="text-3xs font-mono font-bold bg-slate-100 px-2 py-0.5 rounded text-slate-700">
                                {{ $c->opportunities_count }} Lowongan
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- SECTION 5: REKAM JEJAK AUDIT TRAIL (SECTION 8 SPESIFIKASI) -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-4 rounded-full bg-brand-gold-500"></span>
                        <h2 class="text-lg font-black text-slate-900 tracking-tight">Rekam Jejak Audit Sistem (Audit Trail)</h2>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Merekam setiap tindakan pengesahan, penolakan, dan pembuatan lowongan oleh peran berwenang.</p>
                </div>
                <span class="text-3xs font-mono font-bold bg-slate-100 text-slate-700 px-3 py-1 rounded-full border border-slate-200">
                    Total: {{ $totalAuditLogs }} aktivitas
                </span>
            </div>

            @if ($recentAuditLogs->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50/80 text-slate-700 text-3xs font-extrabold uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4">Waktu</th>
                                <th class="px-6 py-4">Pengguna & Peran</th>
                                <th class="px-6 py-4">Tindakan (Action)</th>
                                <th class="px-6 py-4">Keterangan Aktivitas</th>
                                <th class="px-6 py-4">IP Address</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @foreach ($recentAuditLogs as $log)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-3xs font-mono text-slate-400">
                                        {{ $log->created_at->format('d M Y H:i:s') }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-slate-900">
                                        <p class="font-bold text-xs">{{ $log->user?->name ?? 'Sistem Otomatis' }}</p>
                                        <span class="text-3xs font-medium text-slate-500">{{ $log->user?->role_label ?? '-' }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-3xs font-mono font-bold border
                                            @if(str_contains($log->action, 'verify') || str_contains($log->action, 'approve')) bg-emerald-50 text-emerald-800 border-emerald-200
                                            @elseif(str_contains($log->action, 'reject')) bg-rose-50 text-rose-800 border-rose-200
                                            @else bg-blue-50 text-blue-800 border-blue-200 @endif">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-700 max-w-md text-2xs leading-relaxed">
                                        {{ $log->description }}
                                    </td>
                                    <td class="px-6 py-4 font-mono text-3xs text-slate-400">
                                        {{ $log->ip_address ?? '127.0.0.1' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8 text-center text-xs text-slate-500 bg-slate-50 rounded-2xl border border-slate-200">
                    Belum ada aktivitas audit yang terekam. Aktivitas verifikasi oleh admin prodi dan pembuatan peluang oleh perusahaan akan otomatis dicatat di sini.
                </div>
            @endif
        </div>

        <!-- BATAS WEWENANG FOOTER -->
        <div class="p-4 bg-brand-navy-50/70 rounded-2xl border border-brand-navy-200 text-xs text-brand-navy-900 flex items-start gap-3">
            <span class="text-base shrink-0 mt-0.5">ℹ️</span>
            <div>
                <strong>Batas Akses Wewenang Admin Sistem:</strong> Mengelola organisasi, akun, konfigurasi, dan audit teknis; tidak mengubah aturan akademik atas nama program studi (harus melalui verifikasi Admin Prodi).
            </div>
        </div>

    </div>
</x-app-layout>
