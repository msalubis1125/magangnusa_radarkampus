<?php

namespace App\Http\Controllers;

use App\Models\ApplicationLog;
use App\Models\Company;
use App\Models\Institution;
use App\Models\Opportunity;
use App\Models\Program;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Beranda publik MAGANGNUSA.
     */
    public function index(): View
    {
        $institutionCount = Institution::count();
        $programCount = Program::count();
        $companyCount = Company::count();
        $opportunityCount = Opportunity::active()->count();

        $featuredOpportunities = Opportunity::with(['company', 'programs'])
            ->active()
            ->latest()
            ->take(4)
            ->get();

        $partnerCompanies = Company::latest()
            ->take(6)
            ->get();

        $sampleVerifiedLetter = ApplicationLog::whereIn('status', [ApplicationLog::STATUS_APPROVED_DOSEN, ApplicationLog::STATUS_SELESAI])
            ->whereNotNull('verification_token')
            ->first();

        $sampleVerifiedTranscript = \App\Models\InternshipFinalEvaluation::where('status', \App\Models\InternshipFinalEvaluation::STATUS_FINALIZED)
            ->with('applicationLog')
            ->first();

        return view('home', [
            'institutionCount' => $institutionCount,
            'programCount' => $programCount,
            'companyCount' => $companyCount,
            'opportunityCount' => $opportunityCount,
            'featuredOpportunities' => $featuredOpportunities,
            'partnerCompanies' => $partnerCompanies,
            'sampleVerifiedLetter' => $sampleVerifiedLetter,
            'sampleVerifiedTranscript' => $sampleVerifiedTranscript,
        ]);
    }
}
