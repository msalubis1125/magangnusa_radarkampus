<x-app-layout title="Dashboard Admin Sistem — MAGANGNUSA">
    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Admin Sistem -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-800">
                            Peran: {{ $user->role_label }}
                        </span>
                        <span class="text-xs bg-amber-100 text-amber-800 font-medium px-2 py-0.5 rounded">
                            DATA SIMULASI
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ $user->name }}</h1>
                    <p class="text-sm text-slate-500 font-mono mt-0.5">{{ $user->email }} · {{ $user->phone }}</p>
                </div>

                <div class="p-4 bg-slate-100 border border-slate-200 rounded-xl text-left sm:text-right">
                    <p class="text-xs text-slate-600 font-medium">Domain Pengawasan</p>
                    <p class="font-bold text-slate-900 text-sm mt-0.5">Platform-Wide Governance</p>
                    <p class="text-xs text-slate-500">Konfigurasi, Akun, dan Audit Teknis</p>
                </div>
            </div>

            <!-- Kartu Metrik Platform -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-8 pt-6 border-t border-slate-100">
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Total Akun Pengguna</p>
                    <p class="text-2xl font-bold text-indigo-600 mt-0.5">{{ $totalUsers }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Institusi Kampus</p>
                    <p class="text-2xl font-bold text-indigo-600 mt-0.5">{{ $totalInstitutions }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Program Studi</p>
                    <p class="text-2xl font-bold text-indigo-600 mt-0.5">{{ $totalPrograms }}</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-xs text-slate-500 font-medium">Mitra Industri</p>
                    <p class="text-2xl font-bold text-indigo-600 mt-0.5">{{ $totalCompanies }}</p>
                </div>
            </div>
        </div>

        <!-- Tabel Akun Demo Sintetis yang Terdaftar -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs mb-8">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Daftar Akun Pengguna Aktif (Data Simulasi)</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Peran (Role)</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Tanggal Dibuat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentUsers as $u)
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $u->name }}</td>
                                <td class="px-4 py-3 font-mono text-xs">{{ $u->email }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold
                                        @if($u->role === 'mahasiswa') bg-blue-100 text-blue-800
                                        @elseif($u->role === 'admin_prodi') bg-emerald-100 text-emerald-800
                                        @elseif($u->role === 'perusahaan') bg-purple-100 text-purple-800
                                        @else bg-slate-100 text-slate-800 @endif">
                                        {{ $u->role_label }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1.5 text-xs text-emerald-700 font-medium">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-400">{{ $u->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Rekam Jejak Audit Trail (Section 8 Spesifikasi) -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-xs mb-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Rekam Jejak Audit Sistem (Audit Trail)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Merekam setiap tindakan pengesahan, penolakan, dan pembuatan lowongan oleh peran berwenang.</p>
                </div>
                <span class="text-xs font-mono bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg">
                    Total: {{ $totalAuditLogs }} aktivitas
                </span>
            </div>

            @if ($recentAuditLogs->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 text-2xs uppercase border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-3">Waktu</th>
                                <th class="px-4 py-3">Pengguna & Peran</th>
                                <th class="px-4 py-3">Tindakan (Action)</th>
                                <th class="px-4 py-3">Keterangan Aktivitas</th>
                                <th class="px-4 py-3">IP Address</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($recentAuditLogs as $log)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="px-4 py-3 whitespace-nowrap text-2xs font-mono text-slate-400">
                                        {{ $log->created_at->format('d M Y H:i:s') }}
                                    </td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">
                                        <p>{{ $log->user?->name ?? 'Sistem Otomatis' }}</p>
                                        <span class="text-2xs font-normal text-slate-500">{{ $log->user?->role_label ?? '-' }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-block px-2 py-0.5 rounded text-2xs font-mono font-bold
                                            @if(str_contains($log->action, 'verify')) bg-emerald-100 text-emerald-800
                                            @elseif(str_contains($log->action, 'reject')) bg-rose-100 text-rose-800
                                            @else bg-blue-100 text-blue-800 @endif">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700 max-w-md">
                                        {{ $log->description }}
                                    </td>
                                    <td class="px-4 py-3 font-mono text-2xs text-slate-400">
                                        {{ $log->ip_address ?? '127.0.0.1' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-6 text-center text-xs text-slate-500 bg-slate-50 rounded-xl border border-slate-200">
                    Belum ada aktivitas audit yang terekam. Aktivitas verifikasi oleh admin prodi dan pembuatan peluang oleh perusahaan akan otomatis dicatat di sini.
                </div>
            @endif
        </div>

        <div class="p-4 bg-amber-50 rounded-xl border border-amber-200 text-xs text-amber-800">
            <strong>Batas Akses Wewenang Admin Sistem:</strong> Mengelola organisasi, akun, konfigurasi, dan audit teknis; tidak mengubah aturan akademik atas nama program studi (harus melalui verifikasi Admin Prodi).
        </div>

    </div>
</x-app-layout>
