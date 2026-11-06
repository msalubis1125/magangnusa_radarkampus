<x-app-layout title="Masuk ke MAGANGNUSA">
    <div class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="grid lg:grid-cols-12 gap-8 items-start">
            
            <!-- Kolom Kiri: Form Login Standar -->
            <div class="lg:col-span-5 bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Masuk ke MAGANGNUSA</h1>
                    <p class="text-sm text-slate-500 mt-1">Masukkan kredensial akun Anda untuk mengakses dashboard.</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi</label>
                        <input id="password" type="password" name="password" required
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition">
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-slate-600">Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 shadow-xs transition">
                        Masuk Sekarang
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-slate-100 text-center text-xs text-slate-400">
                    Kata sandi default untuk seluruh akun demo adalah: <span class="font-mono font-semibold text-slate-600 bg-slate-100 px-1.5 py-0.5 rounded">password</span>
                </div>
            </div>

            <!-- Kolom Kanan: 1-Klik Login Demo Sintetis -->
            <div class="lg:col-span-7 bg-indigo-50/50 p-8 rounded-2xl border border-indigo-100">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span class="inline-block text-xs font-bold uppercase tracking-wider text-indigo-700 bg-indigo-100 px-2 py-0.5 rounded">
                            Fitur Cepat Evaluator
                        </span>
                        <h2 class="text-xl font-bold text-slate-900 mt-1">1-Klik Masuk Akun Demo Sintetis</h2>
                    </div>
                    <span class="text-xs bg-amber-100 text-amber-800 font-medium px-2 py-1 rounded border border-amber-200">
                        DATA SIMULASI
                    </span>
                </div>

                <p class="text-xs text-slate-600 mb-6 leading-relaxed">
                    Gunakan kartu di bawah ini untuk menguji hak akses masing-masing peran secara instan tanpa perlu mengetik kredensial:
                </p>

                <div class="grid sm:grid-cols-2 gap-4">
                    <!-- Demo 1: Mahasiswa -->
                    <div class="bg-white p-5 rounded-xl border border-slate-200 hover:border-indigo-300 shadow-2xs transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold px-2 py-0.5 rounded bg-blue-100 text-blue-800">Mahasiswa</span>
                                <span class="text-2xs text-slate-400 font-mono">UIN Suska</span>
                            </div>
                            <h3 class="font-bold text-slate-900 text-sm">Fulan Mahasiswa</h3>
                            <p class="text-xs text-slate-500 font-mono mt-0.5">mahasiswa@demo.magangnusa.id</p>
                            <p class="text-xs text-slate-600 mt-2">Profil S1 Sistem Informasi (Semester 5, 94 SKS).</p>
                        </div>
                        <a href="{{ route('demo.login', 'mahasiswa') }}"
                            class="mt-4 text-center py-2 px-3 rounded-lg bg-blue-50 hover:bg-blue-600 hover:text-white text-blue-700 font-semibold text-xs transition border border-blue-200 hover:border-transparent">
                            Masuk sebagai Mahasiswa &rarr;
                        </a>
                    </div>

                    <!-- Demo 2: Admin Prodi -->
                    <div class="bg-white p-5 rounded-xl border border-slate-200 hover:border-indigo-300 shadow-2xs transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Admin Prodi</span>
                                <span class="text-2xs text-slate-400 font-mono">SI UIN Suska</span>
                            </div>
                            <h3 class="font-bold text-slate-900 text-sm">Dr. Ahmad Pengelola, M.Kom</h3>
                            <p class="text-xs text-slate-500 font-mono mt-0.5">adminprodi@demo.magangnusa.id</p>
                            <p class="text-xs text-slate-600 mt-2">Wewenang verifikasi aturan & peluang prodi.</p>
                        </div>
                        <a href="{{ route('demo.login', 'admin_prodi') }}"
                            class="mt-4 text-center py-2 px-3 rounded-lg bg-emerald-50 hover:bg-emerald-600 hover:text-white text-emerald-700 font-semibold text-xs transition border border-emerald-200 hover:border-transparent">
                            Masuk sebagai Admin Prodi &rarr;
                        </a>
                    </div>

                    <!-- Demo 3: Perusahaan -->
                    <div class="bg-white p-5 rounded-xl border border-slate-200 hover:border-indigo-300 shadow-2xs transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold px-2 py-0.5 rounded bg-purple-100 text-purple-800">Perusahaan</span>
                                <span class="text-2xs text-slate-400 font-mono">PT Tekno Solusi</span>
                            </div>
                            <h3 class="font-bold text-slate-900 text-sm">Budi Santoso (HR Lead)</h3>
                            <p class="text-xs text-slate-500 font-mono mt-0.5">perusahaan@demo.magangnusa.id</p>
                            <p class="text-xs text-slate-600 mt-2">Pengelola lowongan internal perusahaan mitra.</p>
                        </div>
                        <a href="{{ route('demo.login', 'perusahaan') }}"
                            class="mt-4 text-center py-2 px-3 rounded-lg bg-purple-50 hover:bg-purple-600 hover:text-white text-purple-700 font-semibold text-xs transition border border-purple-200 hover:border-transparent">
                            Masuk sebagai Perusahaan &rarr;
                        </a>
                    </div>

                    <!-- Demo 4: Admin Sistem -->
                    <div class="bg-white p-5 rounded-xl border border-slate-200 hover:border-indigo-300 shadow-2xs transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-800">Admin Sistem</span>
                                <span class="text-2xs text-slate-400 font-mono">Platform</span>
                            </div>
                            <h3 class="font-bold text-slate-900 text-sm">Administrator MAGANGNUSA</h3>
                            <p class="text-xs text-slate-500 font-mono mt-0.5">admin@demo.magangnusa.id</p>
                            <p class="text-xs text-slate-600 mt-2">Pengelola akun, organisasi, dan audit teknis.</p>
                        </div>
                        <a href="{{ route('demo.login', 'admin_sistem') }}"
                            class="mt-4 text-center py-2 px-3 rounded-lg bg-slate-100 hover:bg-slate-800 hover:text-white text-slate-700 font-semibold text-xs transition border border-slate-200 hover:border-transparent">
                            Masuk sebagai Admin Sistem &rarr;
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
