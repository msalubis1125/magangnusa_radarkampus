<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\EligibilityEvaluation;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentProfileController extends Controller
{
    /**
     * Tampilkan formulir profil minimum mahasiswa.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $profile = StudentProfile::with('program.institution')->where('user_id', $user->id)->firstOrFail();

        return view('mahasiswa.profile.edit', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    /**
     * Perbarui data portofolio dan kontak mandiri mahasiswa.
     * Atribut akademik (NIM, Semester, SKS, IPK, Status) TERKUNCI (Read-Only)
     * demi integritas Single Source of Truth dari SIAKAD / PDDIKTI.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $profile = StudentProfile::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:50'],
            'domicile_city' => ['nullable', 'string', 'max:100'],
            'cv_url' => ['nullable', 'url', 'max:500'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
            'career_interest' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // Perbarui nomor kontak pada User
        $user->update([
            'phone' => $validated['phone'],
        ]);

        // Perbarui portofolio mahasiswa
        // Catatan: Parameter akademik sengaja tidak dimasukkan ke dalam update payload
        // agar tidak dapat dimanipulasi oleh mahasiswa via inspect element maupun API request.
        $profile->update([
            'cv_url' => $validated['cv_url'] ?? null,
            'linkedin_url' => $validated['linkedin_url'] ?? null,
            'portfolio_url' => $validated['portfolio_url'] ?? null,
            'domicile_city' => $validated['domicile_city'] ?? null,
            'career_interest' => $validated['career_interest'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        AuditService::log(
            'update_profile',
            $profile,
            "Mahasiswa {$user->name} memperbarui data portofolio & kontak pribadi (Domisili: {$profile->domicile_city}, Kontak: {$user->phone})",
            ['user_id' => $user->id]
        );

        return redirect()->route('mahasiswa.profil.edit')->with('status', 'Data portofolio dan kontak pribadi berhasil diperbarui!');
    }

    /**
     * Tampilkan riwayat hasil evaluasi Eligibility Lens historis mahasiswa.
     */
    public function evaluations(Request $request): View
    {
        $user = $request->user();

        $evaluations = EligibilityEvaluation::with(['opportunity.company', 'items'])
            ->where('user_id', $user->id)
            ->latest('evaluated_at')
            ->paginate(10);

        return view('mahasiswa.evaluations.index', [
            'user' => $user,
            'evaluations' => $evaluations,
        ]);
    }
}
