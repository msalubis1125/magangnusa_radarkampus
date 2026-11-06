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
        $email = match ($role) {
            'mahasiswa' => 'mahasiswa@demo.magangnusa.id',
            'admin_prodi' => 'adminprodi@demo.magangnusa.id',
            'perusahaan' => 'perusahaan@demo.magangnusa.id',
            'admin_sistem' => 'admin@demo.magangnusa.id',
            default => null,
        };

        if (! $email) {
            return redirect()->route('login')->with('error', 'Peran demo tidak ditemukan.');
        }

        $user = User::where('email', $email)->first();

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
