<?php

namespace App\Providers;

use App\Models\Company;
use App\Models\Institution;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Gate: Admin Sistem
        Gate::define('system-admin', function (User $user) {
            return $user->isAdminSistem();
        });

        // 2. Gate: Mahasiswa dapat mengelola profil sendiri
        Gate::define('manage-own-profile', function (User $user, StudentProfile $profile) {
            return $user->isMahasiswa() && $user->id === $profile->user_id;
        });

        // 3. Gate: Admin Prodi hanya boleh mengelola program studinya sendiri
        Gate::define('manage-program', function (User $user, Program $program) {
            if ($user->isAdminSistem()) {
                // Admin sistem dapat melihat konfigurasi umum, namun aturan akademik prodi adalah domain prodi
                return true;
            }

            if (! $user->isAdminProdi()) {
                return false;
            }

            // Periksa keanggotaan aktif user pada program atau institusi tersebut
            return $user->memberships()
                ->where('status', 'active')
                ->where(function ($query) use ($program) {
                    $query->where('program_id', $program->id)
                        ->orWhere('institution_id', $program->institution_id);
                })
                ->exists();
        });

        // 4. Gate: Perusahaan hanya boleh mengelola peluang dan organisasinya sendiri
        Gate::define('manage-company', function (User $user, Company $company) {
            if ($user->isAdminSistem()) {
                return true;
            }

            if (! $user->isPerusahaan()) {
                return false;
            }

            return $user->memberships()
                ->where('status', 'active')
                ->where('company_id', $company->id)
                ->exists();
        });
    }
}
