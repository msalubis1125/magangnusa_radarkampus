<x-app-layout :title="$opportunity->title . ' — MAGANGNUSA'">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb Navigasi -->
        <nav class="flex text-xs text-slate-500 mb-6 gap-2 items-center">
            <a href="{{ route('home') }}" class="hover:text-indigo-600">Beranda</a>
            <span>/</span>
            <a href="{{ route('peluang.index') }}" class="hover:text-indigo-600">Katalog Magang</a>
            <span>/</span>
            <span class="text-slate-800 font-medium truncate max-w-md">{{ $opportunity->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Kolom Utama: Rincian Peluang, Deskripsi & Persyaratan -->
            <div class="lg:col-span-8 space-y-6">
                
                <!-- Kartu Header Lowongan -->
                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs">
                    
                    <!-- Panel 2 Status Terpisah (Mitra vs Lowongan) -->
                    <div class="flex flex-wrap items-center gap-3 mb-4">
                        <!-- Status Kerja Sama -->
                        @if ($opportunity->company->partnership_status === 'terverifikasi')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Status Kerjasama: Mitra Terverifikasi Kampus
                            </span>
                        @elseif ($opportunity->company->partnership_status === 'belum_diketahui')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span> Status Kerjasama: Belum Diketahui / Mandiri
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                Status Kerjasama: Kedaluwarsa
                            </span>
                        @endif

                        <!-- Status Lowongan -->
                        @if ($opportunity->status === 'aktif')
                            <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                Lowongan Aktif
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                Status Lowongan: {{ $opportunity->status_label }}
                            </span>
                        @endif

                        <span class="text-xs bg-amber-100 text-amber-900 font-medium px-2 py-0.5 rounded">
                            DATA SIMULASI
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                        {{ $opportunity->title }}
                    </h1>

                    <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-slate-600">
                        <span class="font-bold text-slate-900">{{ $opportunity->company->name }}</span>
                        <span>·</span>
                        <span>{{ $opportunity->company->industry }}</span>
                        <span>·</span>
                        <span class="text-slate-500 text-xs font-mono">Diperbarui: {{ $opportunity->updated_at->format('d M Y') }}</span>
                    </div>

                    <!-- Meta Tags -->
                    <div class="mt-6 pt-6 border-t border-slate-100 grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-slate-400 block font-medium">Mode Kerja</span>
                            <span class="font-bold text-slate-800 text-sm mt-0.5 block">{{ $opportunity->work_mode_label }}</span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-slate-400 block font-medium">Lokasi</span>
                            <span class="font-bold text-slate-800 text-sm mt-0.5 block truncate" title="{{ $opportunity->location }}">{{ $opportunity->location }}</span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-slate-400 block font-medium">Kuota Penerimaan</span>
                            <span class="font-bold text-slate-800 text-sm mt-0.5 block">{{ $opportunity->quota }} Mahasiswa</span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl">
                            <span class="text-slate-400 block font-medium">Batas Waktu</span>
                            <span class="font-bold {{ $opportunity->is_deadline_passed ? 'text-rose-600' : 'text-slate-800' }} text-sm mt-0.5 block">
                                {{ $opportunity->application_deadline->format('d M Y') }}
                            </span>
                        </div>
                    </div>

                    <!-- Cakupan Program Studi -->
                    <div class="mt-6">
                        <p class="text-xs font-semibold text-slate-700 mb-2">Program Studi yang Ditargetkan:</p>
                        <div class="flex flex-wrap gap-2">
                            @forelse ($opportunity->programs as $prog)
                                <div class="px-3 py-1.5 rounded-lg bg-indigo-50 border border-indigo-100 text-xs font-medium text-indigo-800">
                                    {{ $prog->name }} · <span class="text-indigo-600 font-semibold">{{ $prog->institution->name }}</span>
                                </div>
                            @empty
                                <span class="text-xs text-slate-500">Terbuka untuk semua program studi</span>
                            @endforelse
                        </div>
                    </div>

                </div>

                <!-- Deskripsi Lowongan -->
                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs">
                    <h2 class="text-lg font-bold text-slate-900 mb-4">Deskripsi Posisi & Tanggung Jawab</h2>
                    <div class="text-slate-700 text-sm leading-relaxed space-y-4">
                        <p>{{ $opportunity->description }}</p>
                    </div>

                    @if ($opportunity->source_note)
                        <div class="mt-6 p-4 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-600">
                            <span class="font-semibold text-slate-800 block mb-0.5">Bukti / Sumber Asal Peluang:</span>
                            <p class="font-mono text-slate-700">{{ $opportunity->source_note }}</p>
                        </div>
                    @endif
                </div>

                <!-- Persyaratan Perusahaan (Dipisahkan secara tegas dari syarat akademik) -->
                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="text-lg font-bold text-slate-900">Persyaratan Kualifikasi Mitra Industri</h2>
                        <span class="text-xs bg-purple-50 text-purple-700 font-semibold px-2.5 py-0.5 rounded-full border border-purple-200">
                            Syarat Perusahaan
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mb-6">
                        Persyaratan ini ditetapkan langsung oleh perusahaan mitra dan dievaluasi terpisah dari syarat akademik kampus.
                    </p>

                    <div class="space-y-4">
                        @forelse ($opportunity->employerRequirements as $req)
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex items-start gap-3">
                                <div class="mt-0.5">
                                    @if ($req->is_mandatory)
                                        <span class="inline-block px-2 py-0.5 text-2xs font-bold rounded bg-rose-100 text-rose-800 uppercase">
                                            Wajib
                                        </span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 text-2xs font-semibold rounded bg-slate-200 text-slate-700 uppercase">
                                            Nilai Plus
                                        </span>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">{{ $req->title }}</h3>
                                    @if ($req->description)
                                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $req->description }}</p>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic">Belum ada persyaratan teknis khusus yang tercatat.</p>
                        @endforelse
                    </div>
                </div>

            </div>

            <!-- Kolom Samping: Aksi, Eligibility Lens Teaser, & Kontak Resmi -->
            <div class="lg:col-span-4 space-y-6">
                
                <!-- Aksi Kanal Resmi Perusahaan & Bookmark -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 mb-1">Pendaftaran & Tindak Lanjut</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Pengiriman berkas lamaran dilakukan langsung melalui kanal resmi mitra industri.
                        </p>
                    </div>

                    @if ($opportunity->is_deadline_passed)
                        <div class="p-3 bg-rose-50 text-rose-800 rounded-xl border border-rose-200 text-xs font-semibold text-center">
                            Pendaftaran lowongan ini telah ditutup.
                        </div>
                    @else
                        <a href="{{ $opportunity->official_application_url }}" target="_blank" rel="noopener noreferrer"
                            class="w-full py-3 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs text-center shadow-xs transition flex items-center justify-center gap-2">
                            <span>Buka Kanal Lamaran Resmi</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    @endif

                    @auth
                        @if (auth()->user()->isMahasiswa())
                            <!-- Tombol Simpan / Bookmark -->
                            <form action="{{ route('mahasiswa.peluang.toggle-save', $opportunity->id) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                    class="w-full py-2.5 px-4 rounded-xl border text-xs font-semibold transition flex items-center justify-center gap-2 {{ $isSaved ? 'bg-amber-50 text-amber-800 border-amber-300 hover:bg-amber-100' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' }}">
                                    @if ($isSaved)
                                        <svg class="w-4 h-4 text-amber-500 fill-current" viewBox="0 0 24 24">
                                            <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                        </svg>
                                        <span>Tersimpan di Daftar Minat (Hapus)</span>
                                    @else
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                        </svg>
                                        <span>Simpan Lowongan Ini</span>
                                    @endif
                                </button>
                            </form>
                        @endif
                    @endauth

                    <div class="text-2xs text-slate-400 text-center">
                        Tautan resmi: <span class="font-mono text-slate-600 break-all">{{ $opportunity->official_application_url }}</span>
                    </div>
                </div>

                @auth
                    @if (auth()->user()->isMahasiswa())
                        <!-- Modul Catat Status Lamaran Mandiri (Status Lamaran: belum_melamar, dicatat_mahasiswa, proses, selesai) -->
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                            <div class="flex items-center justify-between">
                                <h3 class="text-base font-bold text-slate-900">Catat Tindak Lanjut</h3>
                                @if ($applicationLog)
                                    <span class="px-2 py-0.5 rounded text-2xs font-bold border {{ $applicationLog->status_badge_class }}">
                                        {{ $applicationLog->status_label }}
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-2xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                        Belum Dicatat
                                    </span>
                                @endif
                            </div>

                            <p class="text-xs text-slate-500 leading-relaxed">
                                Catat status proses pendaftaran Anda secara mandiri untuk memantau perkembangan seleksi magang.
                            </p>

                            <form action="{{ route('mahasiswa.peluang.log-application', $opportunity->id) }}" method="POST" class="space-y-3">
                                @csrf
                                <div>
                                    <label for="status" class="block text-xs font-semibold text-slate-700 mb-1">Status Lamaran Anda:</label>
                                    <select name="status" id="status" required class="w-full text-xs rounded-xl border-slate-200 focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                        <option value="belum_melamar" {{ ($applicationLog?->status === 'belum_melamar') ? 'selected' : '' }}>Belum Melamar</option>
                                        <option value="dicatat_mahasiswa" {{ ($applicationLog?->status === 'dicatat_mahasiswa') ? 'selected' : '' }}>Sudah Submit di Portal Mitra</option>
                                        <option value="proses" {{ ($applicationLog?->status === 'proses') ? 'selected' : '' }}>Sedang Proses Seleksi / Interview</option>
                                        <option value="selesai" {{ ($applicationLog?->status === 'selesai') ? 'selected' : '' }}>Selesai / Terkonfirmasi</option>
                                    </select>
                                </div>

                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label for="applied_at" class="block text-2xs font-semibold text-slate-700 mb-1">Tanggal Submit:</label>
                                        <input type="date" name="applied_at" id="applied_at" 
                                            value="{{ old('applied_at', $applicationLog?->applied_at?->format('Y-m-d')) }}"
                                            class="w-full text-xs rounded-xl border-slate-200 focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                    </div>
                                    <div>
                                        <label for="application_number" class="block text-2xs font-semibold text-slate-700 mb-1">No. Registrasi / ID:</label>
                                        <input type="text" name="application_number" id="application_number" placeholder="Contoh: REG-2026-09"
                                            value="{{ old('application_number', $applicationLog?->application_number) }}"
                                            class="w-full text-xs rounded-xl border-slate-200 focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                    </div>
                                </div>

                                <div>
                                    <label for="notes" class="block text-2xs font-semibold text-slate-700 mb-1">Catatan Pribadi Mahasiswa:</label>
                                    <textarea name="notes" id="notes" rows="2" placeholder="Contoh: Sudah mengirim CV dan surat pengantar prodi..."
                                        class="w-full text-xs rounded-xl border-slate-200 focus:border-indigo-500 focus:ring focus:ring-indigo-200">{{ old('notes', $applicationLog?->notes) }}</textarea>
                                </div>

                                <button type="submit" 
                                    class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs shadow-xs transition">
                                    {{ $applicationLog ? 'Perbarui Catatan Lamaran' : 'Simpan Catatan Lamaran' }}
                                </button>
                            </form>

                            <div class="p-3 bg-slate-50 rounded-xl text-3xs text-slate-500 border border-slate-200 leading-normal">
                                <strong>Pemberitahuan:</strong> Log ini bersifat mandiri dan dicatat oleh Anda sendiri. Informasi ini tidak mengubah status penerimaan di sistem mitra atau sistem perizinan kampus.
                            </div>
                        </div>
                    @endif
                @endauth

                <!-- Modul Eligibility Lens (Mesin Deterministik Backend) -->
                <div class="bg-indigo-50/80 p-6 rounded-2xl border border-indigo-200 shadow-2xs">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-indigo-700">Eligibility Lens</span>
                        <span class="text-2xs bg-emerald-100 text-emerald-800 font-semibold px-2 py-0.5 rounded-full">Aktif Deterministik</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Pemeriksaan Syarat Akademik</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        Cek kecocokan semester, SKS, dan aturan prodi yang disahkan sebelum mengajukan lamaran resmi.
                    </p>

                    @auth
                        @if (auth()->user()->isMahasiswa() && $studentProfile)
                            
                            <!-- Kartu Snapshot Profil Terdeteksi -->
                            <div class="p-3 bg-white rounded-xl border border-indigo-100 text-xs mb-4 space-y-1">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 font-medium">Profil Anda:</span>
                                    <a href="{{ route('mahasiswa.profil.edit') }}" class="text-2xs text-indigo-600 font-semibold hover:underline">Ubah</a>
                                </div>
                                <p class="font-bold text-slate-900">{{ auth()->user()->name }} ({{ $studentProfile->nim }})</p>
                                <p class="text-slate-600">Semester {{ $studentProfile->semester }} · {{ $studentProfile->sks_completed }} SKS · IPK {{ number_format($studentProfile->gpa, 2) }}</p>
                            </div>

                            <!-- Tombol Eksekusi Eligibility Lens -->
                            <form action="{{ route('peluang.evaluate', $opportunity->id) }}" method="POST" class="mb-4">
                                @csrf
                                <button type="submit" 
                                    class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-xs transition flex items-center justify-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ $latestEvaluation ? 'Jalankan Ulang Evaluasi' : 'Jalankan Eligibility Lens' }}</span>
                                </button>
                            </form>

                            <!-- Hasil Evaluasi Terbaru Jika Ada -->
                            @if ($latestEvaluation)
                                <div class="bg-white p-4 rounded-xl border border-indigo-200 space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-2xs font-bold text-slate-400 uppercase tracking-wider">Hasil Evaluasi:</span>
                                        <span class="px-2 py-0.5 rounded text-2xs font-bold border {{ $latestEvaluation->result_badge_class }}">
                                            {{ $latestEvaluation->result_label }}
                                        </span>
                                    </div>

                                    <p class="text-xs text-slate-700 leading-snug font-medium">
                                        {{ $latestEvaluation->overall_summary }}
                                    </p>

                                    <!-- Butir-Butir Alasan -->
                                    <div class="pt-2 border-t border-slate-100 space-y-2">
                                        @foreach ($latestEvaluation->items as $item)
                                            <div class="text-2xs bg-slate-50 p-2.5 rounded-lg border border-slate-100">
                                                <div class="flex items-center justify-between mb-1">
                                                    <span class="font-bold text-slate-800">{{ $item->rule_label }}</span>
                                                    <span class="font-bold {{ $item->result === 'pass' ? 'text-emerald-700' : ($item->result === 'fail' ? 'text-rose-700' : 'text-amber-700') }}">
                                                        {{ strtoupper($item->result) }}
                                                    </span>
                                                </div>
                                                <p class="text-slate-600">{{ $item->reason }}</p>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="pt-2 text-3xs text-slate-400 flex items-center justify-between font-mono">
                                        <span>Versi Aturan: {{ $latestEvaluation->rule_version }}</span>
                                        <span>{{ $latestEvaluation->evaluated_at->format('d M Y H:i') }}</span>
                                    </div>
                                </div>
                            @endif

                        @else
                            <div class="p-3 bg-white rounded-xl border border-indigo-100 text-xs text-slate-600">
                                Anda masuk sebagai <strong>{{ auth()->user()->role_label }}</strong>.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" 
                            class="w-full py-2.5 px-4 rounded-xl bg-white hover:bg-slate-50 text-indigo-700 font-semibold text-xs text-center border border-indigo-200 shadow-2xs transition block">
                            Masuk untuk Cek Kelayakan Profil &rarr;
                        </a>
                    @endauth
                </div>

                <!-- Kontak Resmi & Batasan Hukum -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs text-xs space-y-4">
                    <div>
                        <h4 class="font-bold text-slate-900 mb-1">Kontak Penanggung Jawab</h4>
                        <p class="text-slate-600">{{ $opportunity->company->contact_person }}</p>
                        <p class="font-mono text-indigo-600 mt-0.5">{{ $opportunity->contact_email ?? $opportunity->company->contact_email }}</p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 text-slate-500 leading-relaxed">
                        <strong class="text-slate-700 block mb-1">Batasan Hasil:</strong>
                        Kesesuaian pada sistem berarti mahasiswa cocok dengan aturan yang tercatat pada tanggal evaluasi. Hal ini bukan jaminan izin final kampus, jaminan diterima perusahaan, atau konversi kredit otomatis.
                    </div>
                </div>

            </div>

        </div>

    </div>
</x-app-layout>
