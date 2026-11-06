<x-app-layout title="Tinjau & Verifikasi Lowongan — MAGANGNUSA">
    <div class="py-8 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-xs text-slate-500 mb-6 gap-2 items-center">
            <a href="{{ route('admin-prodi.dashboard') }}" class="hover:text-indigo-600">Dashboard Admin Prodi</a>
            <span>/</span>
            <a href="{{ route('admin-prodi.verifikasi.index') }}" class="hover:text-indigo-600">Antrean Verifikasi</a>
            <span>/</span>
            <span class="text-slate-800 font-medium truncate max-w-sm">{{ $opportunity->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Kolom Rincian Peluang -->
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs">
                    
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700">
                            Perusahaan: {{ $opportunity->company->name }}
                        </span>
                        @if ($opportunity->company->partnership_status === 'terverifikasi')
                            <span class="text-2xs font-semibold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">
                                Status Mitra: Terverifikasi Kampus
                            </span>
                        @else
                            <span class="text-2xs font-semibold px-2 py-0.5 rounded bg-amber-100 text-amber-800">
                                Status Mitra: Belum Diketahui / Mandiri
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl font-extrabold text-slate-900 leading-tight">
                        {{ $opportunity->title }}
                    </h1>

                    <div class="mt-4 grid grid-cols-2 gap-3 text-xs bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <div>
                            <span class="text-slate-400 block font-medium">Mode Kerja & Kuota:</span>
                            <span class="font-bold text-slate-800">{{ $opportunity->work_mode_label }} · {{ $opportunity->quota }} orang</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-medium">Batas Waktu Pendaftaran:</span>
                            <span class="font-bold text-slate-800">{{ $opportunity->application_deadline->format('d M Y') }}</span>
                        </div>
                        <div class="col-span-2 pt-2 border-t border-slate-200/60">
                            <span class="text-slate-400 block font-medium">Bukti Dokumen / Nomor Surat:</span>
                            <span class="font-mono text-slate-700 font-semibold">{{ $opportunity->source_note ?? 'Tidak ada nomor surat tercatat' }}</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-sm font-bold text-slate-900 mb-2">Deskripsi Posisi Magang:</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $opportunity->description }}</p>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-sm font-bold text-slate-900 mb-2">Persyaratan Kualifikasi Mitra:</h3>
                        <div class="space-y-2">
                            @forelse ($opportunity->employerRequirements as $req)
                                <div class="p-3 bg-slate-50 rounded-lg text-xs flex items-start gap-2 border border-slate-200">
                                    <span class="font-bold {{ $req->is_mandatory ? 'text-rose-600' : 'text-slate-500' }}">
                                        [{{ $req->is_mandatory ? 'WAJIB' : 'OPSIONAL' }}]
                                    </span>
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $req->title }}</p>
                                        @if ($req->description)
                                            <p class="text-2xs text-slate-500 mt-0.5">{{ $req->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-slate-400 italic">Tidak ada syarat khusus.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400">Tautan Lamaran:</span>
                        <a href="{{ $opportunity->official_application_url }}" target="_blank" class="text-indigo-600 font-semibold hover:underline truncate max-w-xs">
                            {{ $opportunity->official_application_url }} &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Kolom Formulir Verifikasi & Keputusan Admin Prodi -->
            <div class="lg:col-span-5 space-y-6">
                
                <!-- Status Saat Ini -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                    <h3 class="text-sm font-bold text-slate-900 mb-3">Status Verifikasi Program Studi Saat Ini</h3>
                    
                    <div class="p-4 rounded-xl mb-4
                        @if ($pivot->verification_status === 'disetujui') bg-emerald-50 border border-emerald-200 text-emerald-900
                        @elseif ($pivot->verification_status === 'ditolak') bg-rose-50 border border-rose-200 text-rose-900
                        @else bg-amber-50 border border-amber-200 text-amber-900 @endif">
                        <div class="flex items-center gap-2 font-bold text-sm">
                            <span class="w-2.5 h-2.5 rounded-full 
                                @if ($pivot->verification_status === 'disetujui') bg-emerald-600
                                @elseif ($pivot->verification_status === 'ditolak') bg-rose-600
                                @else bg-amber-600 @endif"></span>
                            <span>Status: {{ ucfirst($pivot->verification_status ?? 'Menunggu Verifikasi') }}</span>
                        </div>
                        @if ($pivot->verification_notes)
                            <p class="text-xs mt-2 pl-4 border-l-2 border-slate-300 italic">"{{ $pivot->verification_notes }}"</p>
                        @endif
                        @if ($pivot->verified_at)
                            <p class="text-2xs text-slate-500 mt-2 font-mono">Diverifikasi pada: {{ \Carbon\Carbon::parse($pivot->verified_at)->format('d M Y H:i') }}</p>
                        @endif
                    </div>

                    <p class="text-2xs text-slate-500 leading-relaxed">
                        Anda bertindak sebagai Admin Pengelola Program Studi <strong>{{ $program->name }}</strong>. Keputusan Anda menentukan apakah lowongan ini diakui secara akademik untuk mahasiswa prodi ini.
                    </p>
                </div>

                <!-- Form 1: Setujui Lowongan -->
                <div class="bg-emerald-50/60 p-6 rounded-2xl border border-emerald-200 shadow-xs">
                    <h3 class="text-sm font-bold text-emerald-950 mb-1">Setujui Peluang Magang</h3>
                    <p class="text-2xs text-emerald-800 mb-4">Pengesahan peluang bagi mahasiswa {{ $program->name }}.</p>

                    <form action="{{ route('admin-prodi.verifikasi.approve', $opportunity->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="academic_credits" class="block text-xs font-bold text-emerald-900 mb-1">Ekuivalensi SKS Akademik</label>
                            <input type="number" name="academic_credits" id="academic_credits" min="1" max="24" value="{{ old('academic_credits', $pivot->academic_credits ?? 20) }}"
                                class="w-full px-3 py-2 rounded-lg border border-emerald-300 text-xs bg-white focus:ring-2 focus:ring-emerald-500">
                            <span class="text-2xs text-emerald-700 mt-0.5 block">Default 20 SKS untuk program magang penuh semester.</span>
                        </div>

                        <div>
                            <label for="approve_notes" class="block text-xs font-bold text-emerald-900 mb-1">Catatan Persetujuan (Opsional)</label>
                            <textarea name="notes" id="approve_notes" rows="2" placeholder="Contoh: Sesuai profil kompetensi Software Engineering Prodi SI UIN Suska."
                                class="w-full px-3 py-2 rounded-lg border border-emerald-300 text-xs bg-white focus:ring-2 focus:ring-emerald-500">{{ old('notes', $pivot->verification_notes) }}</textarea>
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-xs transition">
                            Simpan & Setujui Lowongan
                        </button>
                    </form>
                </div>

                <!-- Form 2: Tolak Lowongan -->
                <div class="bg-rose-50/60 p-6 rounded-2xl border border-rose-200 shadow-xs">
                    <h3 class="text-sm font-bold text-rose-950 mb-1">Tolak Pengakuan Lowongan</h3>
                    <p class="text-2xs text-rose-800 mb-4">Wajib menyertakan alasan penolakan bagi pihak perusahaan/mitra.</p>

                    <form action="{{ route('admin-prodi.verifikasi.reject', $opportunity->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="reject_notes" class="block text-xs font-bold text-rose-900 mb-1">Alasan Penolakan <span class="text-rose-600">*</span></label>
                            <textarea name="notes" id="reject_notes" rows="2" required placeholder="Contoh: Dokumen kerja sama belum terdaftar di dekanat atau ruang lingkup tidak relevan."
                                class="w-full px-3 py-2 rounded-lg border border-rose-300 text-xs bg-white focus:ring-2 focus:ring-rose-500"></textarea>
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs shadow-xs transition">
                            Tolak Lowongan Ini
                        </button>
                    </form>
                </div>

            </div>

        </div>

    </div>
</x-app-layout>
