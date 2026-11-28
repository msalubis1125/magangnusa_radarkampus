@php
    $currentUser = auth()->user();
    $currentRole = $currentUser?->role ?? 'tamu';
@endphp

<!-- FLOATING INTERACTIVE DEMO ROLE SWITCHER (DOCKED BOTTOM-RIGHT SO IT NEVER OCCLUDES ACTION BUTTONS) -->
<div x-data="{ expanded: false, minimized: false, showPitchModal: false }" 
     class="fixed bottom-4 right-4 z-50 no-print transition-all duration-300 flex flex-col items-end">
    
    <!-- Ultra-Compact Minimized Pill -->
    <button x-show="minimized && !expanded"
            x-cloak
            @click="minimized = false"
            type="button"
            class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-950/90 hover:bg-slate-900 backdrop-blur-md border border-slate-700 shadow-lg text-white text-[11px] font-extrabold transition"
            title="Tampilkan Panel Demo Role Switcher">
        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
        <span class="text-brand-gold-400">DEMO</span>
        <span class="text-slate-300">▴</span>
    </button>

    <!-- Compact Corner Pill (Default Docked Bottom-Right) -->
    <div x-show="!expanded && !minimized" 
         class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-950/90 backdrop-blur-md border border-slate-700/90 shadow-xl text-white text-[11px]">
        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
        <span class="font-extrabold text-brand-gold-400 tracking-wide hidden sm:inline">DEMO:</span>
        <span class="font-bold text-slate-200 max-w-[160px] truncate">
            @if ($currentUser)
                {{ $currentUser->role_label }}
            @else
                Tamu
            @endif
        </span>
        <button @click="expanded = true" type="button"
                class="ml-1 px-2 py-0.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-extrabold text-[10px] transition shadow-xs whitespace-nowrap">
            Peran ▴
        </button>
        <a href="{{ route('presentasi') }}" 
           target="_blank"
           class="px-2 py-0.5 rounded-lg bg-indigo-600/80 hover:bg-indigo-600 text-white font-bold text-[10px] border border-indigo-400/30 transition flex items-center gap-1 shadow-xs whitespace-nowrap"
           title="Buka Slide Deck Interaktif Presentasi Lomba">
            🖥️ Slide Deck
        </a>
        <button @click="showPitchModal = true" type="button"
                class="px-1.5 py-0.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-amber-300 font-bold text-[10px] border border-slate-700 transition whitespace-nowrap"
                title="Skenario Pitching 10 Menit">
            ⚡ Pitch
        </button>
        <button @click="minimized = true" type="button"
                class="ml-0.5 text-slate-400 hover:text-white px-1 text-[10px] font-bold transition"
                title="Kecilkan Panel Demo">
            —
        </button>
    </div>

    <!-- Expanded Dock Bar -->
    <div x-show="expanded" 
         x-cloak
         @click.away="expanded = false"
         class="p-4 rounded-3xl bg-slate-950/95 backdrop-blur-xl border border-slate-700 shadow-2xl text-white max-w-3xl w-[92vw] sm:w-auto space-y-3">
        
        <div class="flex items-center justify-between gap-4 border-b border-slate-800 pb-2.5">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                <span class="text-xs font-black uppercase tracking-wider text-brand-gold-400">
                    Akses Demonstrasi Tripartit MBKM (1-Click Role Switcher)
                </span>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('presentasi') }}" 
                   target="_blank"
                   class="text-[11px] font-bold text-indigo-300 hover:text-indigo-200 bg-indigo-500/10 px-2.5 py-1 rounded-lg border border-indigo-500/30 transition flex items-center gap-1">
                    🖥️ Buka Slide Deck
                </a>
                <button @click="showPitchModal = true" 
                        class="text-[11px] font-bold text-amber-300 hover:text-amber-200 bg-amber-500/10 px-2.5 py-1 rounded-lg border border-amber-500/30 transition">
                    💡 Panduan Presentasi Juri
                </button>
                <button @click="expanded = false" 
                        class="text-slate-400 hover:text-white text-xs font-bold p-1">
                    ✕
                </button>
            </div>
        </div>

        <!-- 5 Quick Switch Buttons -->
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 text-xs">
            <!-- 1. Mahasiswa ITB -->
            <a href="{{ route('demo.login', 'mahasiswa') }}" 
               class="p-2.5 rounded-2xl border transition flex flex-col items-center text-center group {{ $currentRole === 'mahasiswa' ? 'bg-[#0066CC]/30 border-[#0066CC] ring-1 ring-[#0066CC]' : 'bg-slate-900 border-slate-800 hover:border-slate-700 hover:bg-slate-800' }}">
                <span class="text-xl mb-1 group-hover:scale-110 transition">🎓</span>
                <span class="font-extrabold text-white text-[11px] block">Mahasiswa ITB</span>
                <span class="text-[9px] text-slate-400 block mt-0.5">Ahmad Fauzan</span>
                <span class="text-[8px] text-emerald-400 font-mono mt-1 font-bold">Logbook 320 Jam</span>
            </a>

            <!-- 2. Mitra Perusahaan -->
            <a href="{{ route('demo.login', 'perusahaan') }}" 
               class="p-2.5 rounded-2xl border transition flex flex-col items-center text-center group {{ $currentRole === 'perusahaan' ? 'bg-[#0066CC]/30 border-[#0066CC] ring-1 ring-[#0066CC]' : 'bg-slate-900 border-slate-800 hover:border-slate-700 hover:bg-slate-800' }}">
                <span class="text-xl mb-1 group-hover:scale-110 transition">🏢</span>
                <span class="font-extrabold text-white text-[11px] block">Mentor Mitra</span>
                <span class="text-[9px] text-slate-400 block mt-0.5">PT Nusantara</span>
                <span class="text-[8px] text-blue-300 font-mono mt-1 font-bold">Evaluasi 360°</span>
            </a>

            <!-- 3. Dosen Pembimbing ITB -->
            <a href="{{ route('demo.login', 'dosen') }}" 
               class="p-2.5 rounded-2xl border transition flex flex-col items-center text-center group {{ $currentRole === 'dosen' ? 'bg-[#0066CC]/30 border-[#0066CC] ring-1 ring-[#0066CC]' : 'bg-slate-900 border-slate-800 hover:border-slate-700 hover:bg-slate-800' }}">
                <span class="text-xl mb-1 group-hover:scale-110 transition">👨‍🏫</span>
                <span class="font-extrabold text-white text-[11px] block">Dosen Pembimbing</span>
                <span class="text-[9px] text-slate-400 block mt-0.5">STEI ITB</span>
                <span class="text-[8px] text-purple-300 font-mono mt-1 font-bold">CPL &amp; Transkrip</span>
            </a>

            <!-- 4. Admin Prodi ITB -->
            <a href="{{ route('demo.login', 'admin_prodi') }}" 
               class="p-2.5 rounded-2xl border transition flex flex-col items-center text-center group {{ $currentRole === 'admin_prodi' ? 'bg-[#0066CC]/30 border-[#0066CC] ring-1 ring-[#0066CC]' : 'bg-slate-900 border-slate-800 hover:border-slate-700 hover:bg-slate-800' }}">
                <span class="text-xl mb-1 group-hover:scale-110 transition">🏛️</span>
                <span class="font-extrabold text-white text-[11px] block">Kaprodi IF</span>
                <span class="text-[9px] text-slate-400 block mt-0.5">Aturan MBKM</span>
                <span class="text-[8px] text-amber-300 font-mono mt-1 font-bold">Ekstraksi Gemini</span>
            </a>

            <!-- 5. Admin Sistem / Auditor -->
            <a href="{{ route('demo.login', 'admin_sistem') }}" 
               class="p-2.5 rounded-2xl border transition flex flex-col items-center text-center group {{ $currentRole === 'admin_sistem' ? 'bg-[#0066CC]/30 border-[#0066CC] ring-1 ring-[#0066CC]' : 'bg-slate-900 border-slate-800 hover:border-slate-700 hover:bg-slate-800' }} col-span-2 sm:col-span-1">
                <span class="text-xl mb-1 group-hover:scale-110 transition">🛡️</span>
                <span class="font-extrabold text-white text-[11px] block">Admin Sistem</span>
                <span class="text-[9px] text-slate-400 block mt-0.5">Auditor Lomba</span>
                <span class="text-[8px] text-teal-300 font-mono mt-1 font-bold">Cockpit &amp; API</span>
            </a>
        </div>

        <div class="flex items-center justify-between text-[10px] text-slate-400 pt-1 border-t border-slate-800/80">
            <span>💡 Mode Penjurian Aktif (Zero Password Friction)</span>
            <span class="font-mono text-slate-500">SHA-256 Tamper-Proof Enabled</span>
        </div>
    </div>

    <!-- Pitching Scenario Modal (10 Menit Dewan Juri) -->
    <div x-show="showPitchModal" 
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
        <div @click.away="showPitchModal = false" 
             class="bg-white rounded-3xl p-6 sm:p-8 max-w-2xl w-full text-slate-900 shadow-2xl border border-slate-200 space-y-4 max-h-[85vh] overflow-y-auto">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <span class="text-xl">🏆</span>
                    <div>
                        <h3 class="text-base font-black text-slate-900">Skenario Presentasi Dewan Juri (10 Menit)</h3>
                        <p class="text-2xs text-slate-500">Alur demonstrasi optimal untuk memenangkan kompetisi.</p>
                    </div>
                </div>
                <button @click="showPitchModal = false" class="text-slate-400 hover:text-slate-700 font-bold p-1">✕</button>
            </div>

            <div class="space-y-3 text-xs leading-relaxed">
                <!-- Menit 01-02 -->
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                    <span class="font-extrabold text-[#0066CC] uppercase text-[10px] block">Menit 01 - 02: Paradoks MBKM Konvensional (Problem)</span>
                    <p class="text-slate-700 mt-1">
                        Sampaikan bahwa ribuan mahasiswa magang menghadapi ketidakpastian konversi 20 SKS, manipulasi jam kerja, dan industri enggan bermitra karena kerumitan insentif pajak PMK 128/2019.
                    </p>
                </div>

                <!-- Menit 03-05 -->
                <div class="p-3.5 rounded-2xl bg-blue-50 border border-blue-200">
                    <span class="font-extrabold text-[#0066CC] uppercase text-[10px] block">Menit 03 - 05: Arsitektur 5-Gate &amp; E-Seal SHA-256 (Solution)</span>
                    <p class="text-slate-700 mt-1">
                        Tunjukkan <strong>Gate 01 s.d. Gate 05</strong>. Buka <strong>Surat Tugas Resmi</strong> atau <strong>Transkrip 20 SKS</strong> untuk memperlihatkan segel tamper-evident SHA-256 yang sah di mata Dikti dan Kemenkeu.
                    </p>
                </div>

                <!-- Menit 06-08 -->
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200">
                    <span class="font-extrabold text-emerald-800 uppercase text-[10px] block">Menit 06 - 08: Live Tripartit Collaboration (Execution)</span>
                    <p class="text-slate-700 mt-1">
                        Gunakan <strong>Role Switcher</strong> di bawah layar: Pindah dari Mahasiswa (Logbook 960 jam) &rarr; Mentor Industri (Review 5 Bintang &amp; Golden Ticket) &rarr; Dosen STEI ITB (Validasi CPL &amp; Terbitkan Transkrip).
                    </p>
                </div>

                <!-- Menit 09-10 -->
                <div class="p-3.5 rounded-2xl bg-purple-50 border border-purple-200">
                    <span class="font-extrabold text-purple-800 uppercase text-[10px] block">Menit 09 - 10: Closing the Loop &amp; Konsol Integrasi (Impact)</span>
                    <p class="text-slate-700 mt-1">
                        Buka <strong>Konsol Integrasi API</strong> (Audit Trail, Mock PDDikti, Super Tax PMK 128) dan tunjukkan <strong>Transkrip Resmi MBKM 20 SKS</strong> siap unduh PDF.
                    </p>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                <span class="text-3xs text-slate-400">MAGANGNUSA &bull; Platform Magang Industri Standar Nasional</span>
                <button @click="showPitchModal = false" 
                        class="px-4 py-2 rounded-xl bg-slate-900 text-white font-bold text-xs hover:bg-slate-800 transition">
                    Tutup Panduan
                </button>
            </div>
        </div>
    </div>
</div>
