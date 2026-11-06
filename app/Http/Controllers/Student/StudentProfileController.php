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
     * Perbarui atribut minimum mahasiswa untuk evaluasi kelayakan.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $profile = StudentProfile::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:30', 'unique:student_profiles,nim,' . $profile->id],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'sks_completed' => ['required', 'integer', 'min:0', 'max:160'],
            'gpa' => ['required', 'numeric', 'min:0.00', 'max:4.00'],
            'academic_status' => ['required', 'in:aktif,cuti,lulus'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $profile->update($validated);

        AuditService::log(
            'update_profile',
            $profile,
            "Mahasiswa {$user->name} memperbarui data profil akademik (Semester {$validated['semester']}, {$validated['sks_completed']} SKS, IPK {$validated['gpa']})"
        );

        return redirect()->route('mahasiswa.dashboard')->with('status', 'Profil akademik berhasil diperbarui.');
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
