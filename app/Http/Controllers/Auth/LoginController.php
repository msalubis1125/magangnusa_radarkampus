<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Tampilkan formulir login dengan switcher akun demo sintetis.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Proses autentikasi standar (email + password).
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            /** @var User $user */
            $user = Auth::user();

            if (! $user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun Anda dinonaktifkan. Silakan hubungi administrator.',
                ]);
            }

            return redirect()->intended($user->getDashboardUrl());
        }

        return back()->withErrors([
            'email' => 'Kombinasi email dan kata sandi yang Anda masukkan tidak cocok.',
        ])->onlyInput('email');
    }

    /**
     * Fitur 1-Klik Login Demo Sintetis untuk mempermudah evaluasi lokal.
     */
    public function demoLogin(string $role): RedirectResponse
    {
        $emails = match ($role) {
            'mahasiswa' => ['13521001@mahasiswa.itb.ac.id', 'mahasiswa@demo.magangnusa.id'],
            'admin_prodi' => ['prodi-stei@itb.ac.id', 'adminprodi@demo.magangnusa.id'],
            'dosen' => ['pembimbing@itb.ac.id', 'dosen@demo.magangnusa.id'],
            'perusahaan' => ['hr@tekno-nusantara.example.id', 'perusahaan@demo.magangnusa.id'],
            'admin_sistem' => ['admin@itb.ac.id', 'admin@demo.magangnusa.id'],
            default => [],
        };

        if (empty($emails)) {
            return redirect()->route('login')->with('error', 'Peran demo tidak ditemukan.');
        }

        $user = User::whereIn('email', $emails)->first();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Data demo belum di-seed. Silakan jalankan `php artisan db:seed`.');
        }

        Auth::login($user);
        request()->session()->regenerate();

        return redirect()->to($user->getDashboardUrl());
    }

    /**
     * Keluar dari aplikasi (logout).
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah berhasil keluar.');
    }
}
