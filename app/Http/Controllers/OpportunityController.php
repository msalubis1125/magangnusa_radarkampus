<?php

namespace App\Http\Controllers;

use App\Models\ApplicationLog;
use App\Models\EligibilityEvaluation;
use App\Models\Opportunity;
use App\Models\SavedOpportunity;
use App\Models\StudentProfile;
use App\Services\AuditService;
use App\Services\EligibilityLensEngine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OpportunityController extends Controller
{
    /**
     * Halaman Katalog Peluang Magang Publik.
     */
    public function index(): View
    {
        return view('opportunities.index');
    }

    /**
     * Halaman Detail Peluang Magang.
     */
    public function show(int $id, Request $request): View
    {
        $opportunity = Opportunity::with(['company', 'programs.institution', 'employerRequirements'])
            ->findOrFail($id);

        $user = $request->user();
        $studentProfile = null;
        $latestEvaluation = null;
        $isSaved = false;
        $applicationLog = null;

        if ($user && $user->isMahasiswa()) {
            $studentProfile = StudentProfile::with('program')->where('user_id', $user->id)->first();

            $isSaved = SavedOpportunity::where('user_id', $user->id)
                ->where('opportunity_id', $opportunity->id)
                ->exists();

            $applicationLog = ApplicationLog::where('user_id', $user->id)
                ->where('opportunity_id', $opportunity->id)
                ->first();

            if ($studentProfile) {
                $latestEvaluation = EligibilityEvaluation::with('items')
                    ->where('user_id', $user->id)
                    ->where('opportunity_id', $opportunity->id)
                    ->latest('evaluated_at')
                    ->first();
            }
        }

        return view('opportunities.show', [
            'opportunity' => $opportunity,
            'studentProfile' => $studentProfile,
            'latestEvaluation' => $latestEvaluation,
            'isSaved' => $isSaved,
            'applicationLog' => $applicationLog,
        ]);
    }

    /**
     * Jalankan evaluasi kelayakan deterministik (Eligibility Lens)
     */
    public function evaluate(int $id, Request $request, EligibilityLensEngine $engine): RedirectResponse
    {
        $user = $request->user();

        if (! $user || ! $user->isMahasiswa()) {
            abort(403, 'Akses Ditolak: Hanya mahasiswa yang dapat menjalankan evaluasi kelayakan akademik.');
        }

        $opportunity = Opportunity::findOrFail($id);
        $studentProfile = StudentProfile::with('program')->where('user_id', $user->id)->first();

        if (! $studentProfile) {
            return back()->with('error', 'Profil mahasiswa belum dibuat. Silakan lengkapi profil Anda terlebih dahulu.');
        }

        $evaluation = $engine->evaluate($studentProfile, $opportunity);

        AuditService::log(
            'evaluate_eligibility',
            $evaluation,
            "Mahasiswa {$user->name} mengevaluasi peluang {$opportunity->title}. Hasil: {$evaluation->result_label} (Versi Aturan: {$evaluation->rule_version})"
        );

        return redirect()->route('peluang.show', $opportunity->id)->with('status', 'Pemeriksaan Eligibility Lens berhasil dijalankan.');
    }
}
