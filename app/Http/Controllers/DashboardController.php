<?php

namespace App\Http\Controllers;

use App\Models\AcademicRuleSet;
use App\Models\ApplicationLog;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\EligibilityEvaluation;
use App\Models\Institution;
use App\Models\Membership;
use App\Models\Opportunity;
use App\Models\Program;
use App\Models\SavedOpportunity;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard untuk Mahasiswa
     */
    public function mahasiswa(Request $request): View
    {
        $user = $request->user();
        $profile = StudentProfile::with('program.institution')->where('user_id', $user->id)->first();

        // Data Irisan 4: Simpanan & Pelacakan Lamaran Mahasiswa
        $savedOpportunities = SavedOpportunity::with(['opportunity.company'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(4)
            ->get();
        $savedCount = SavedOpportunity::where('user_id', $user->id)->count();

        $applicationLogs = ApplicationLog::with(['opportunity.company', 'supervisor', 'logbooks'])
            ->where('user_id', $user->id)
            ->latest('updated_at')
            ->take(5)
            ->get();
        $applicationLogsCount = ApplicationLog::where('user_id', $user->id)->count();

        $latestEvaluations = EligibilityEvaluation::with(['opportunity.company'])
            ->where('user_id', $user->id)
            ->latest('evaluated_at')
            ->take(3)
            ->get();

        // Smart Recommendation Engine: Lowongan Rekomendasi Terpersonalisasi Mahasiswa
        $recommendationService = app(RecommendationService::class);
        $recommendedOpportunities = $recommendationService->getRecommendationsForStudent($user, 4);

        return view('dashboard.mahasiswa', [
            'user' => $user,
            'profile' => $profile,
            'savedOpportunities' => $savedOpportunities,
            'savedCount' => $savedCount,
            'applicationLogs' => $applicationLogs,
            'applicationLogsCount' => $applicationLogsCount,
            'latestEvaluations' => $latestEvaluations,
            'recommendedOpportunities' => $recommendedOpportunities,
        ]);
    }

    /**
     * Dashboard untuk Admin Program Studi
     */
    public function adminProdi(Request $request): View
    {
        $user = $request->user();
        
        // Scope admin prodi: ambil program & institusi tempat user bertugas
        $membership = Membership::with(['program', 'institution'])
            ->where('user_id', $user->id)
            ->where('role', User::ROLE_ADMIN_PRODI)
            ->where('status', 'active')
            ->first();

        $program = $membership?->program;
        $institution = $membership?->institution ?? $program?->institution;

        $studentCount = $program 
            ? StudentProfile::where('program_id', $program->id)->count()
            : 0;

        // Antrean verifikasi lowongan untuk prodi ini
        $pendingVerificationCount = 0;
        $approvedCount = 0;
        $recentOpportunities = collect();

        if ($program) {
            $pendingVerificationCount = Opportunity::whereHas('programs', function ($q) use ($program) {
                $q->where('programs.id', $program->id)
                  ->where('opportunity_programs.verification_status', 'menunggu');
            })->count();

            $approvedCount = Opportunity::whereHas('programs', function ($q) use ($program) {
                $q->where('programs.id', $program->id)
                  ->where('opportunity_programs.verification_status', 'disetujui');
            })->count();

            $recentOpportunities = Opportunity::with(['company', 'programs' => function ($q) use ($program) {
                $q->where('programs.id', $program->id);
            }])
            ->whereHas('programs', function ($q) use ($program) {
                $q->where('programs.id', $program->id);
            })
            ->latest()
            ->take(5)
            ->get();
        }

        // Agregasi Pelacakan Lamaran Mahasiswa Prodi
        $studentUserIds = $program ? StudentProfile::where('program_id', $program->id)->pluck('user_id') : collect();

        $studentApplicationStats = [
            'total_students_applied' => ApplicationLog::whereIn('user_id', $studentUserIds)->distinct('user_id')->count('user_id'),
            'total_logs' => ApplicationLog::whereIn('user_id', $studentUserIds)->count(),
            'dicatat' => ApplicationLog::whereIn('user_id', $studentUserIds)->where('status', ApplicationLog::STATUS_DICATAT)->count(),
            'proses' => ApplicationLog::whereIn('user_id', $studentUserIds)->where('status', ApplicationLog::STATUS_PROSES)->count(),
            'selesai' => ApplicationLog::whereIn('user_id', $studentUserIds)->where('status', ApplicationLog::STATUS_SELESAI)->count(),
        ];

        $recentStudentApplications = ApplicationLog::with(['user.studentProfile', 'opportunity.company'])
            ->whereIn('user_id', $studentUserIds)
            ->latest('updated_at')
            ->take(6)
            ->get();

        return view('dashboard.admin-prodi', [
            'user' => $user,
            'membership' => $membership,
            'program' => $program,
            'institution' => $institution,
            'studentCount' => $studentCount,
            'pendingVerificationCount' => $pendingVerificationCount,
            'approvedCount' => $approvedCount,
            'recentOpportunities' => $recentOpportunities,
            'studentApplicationStats' => $studentApplicationStats,
            'recentStudentApplications' => $recentStudentApplications,
        ]);
    }

    /**
     * Dashboard untuk Admin Perusahaan / Mitra Industri
     */
    public function perusahaan(Request $request): View
    {
        $user = $request->user();

        // Scope perusahaan: ambil perusahaan tempat user bertugas
        $membership = Membership::with('company')
            ->where('user_id', $user->id)
            ->where('role', User::ROLE_PERUSAHAAN)
            ->where('status', 'active')
            ->first();

        $company = $membership?->company;

        $opportunities = $company 
            ? Opportunity::with('programs')
                ->where('company_id', $company->id)
                ->latest()
                ->get()
            : collect();

        $activeCount = $opportunities->where('status', 'aktif')->count();
        $totalCount = $opportunities->count();

        return view('dashboard.perusahaan', [
            'user' => $user,
            'membership' => $membership,
            'company' => $company,
            'opportunities' => $opportunities,
            'activeCount' => $activeCount,
            'totalCount' => $totalCount,
        ]);
    }

    /**
     * Dashboard untuk Admin Sistem (Central Platform Governance Cockpit)
     */
    public function adminSistem(Request $request): View
    {
        $user = $request->user();

        $totalUsers = User::count();
        $totalInstitutions = Institution::count();
        $totalPrograms = Program::count();
        $totalCompanies = Company::count();
        $totalStudents = StudentProfile::count();
        $totalOpportunities = Opportunity::count();
        $totalAuditLogs = AuditLog::count();
        $totalSaved = SavedOpportunity::count();
        $totalApplicationLogs = ApplicationLog::count();

        $recentUsers = User::latest()->take(6)->get();
        $recentAuditLogs = AuditLog::with('user')->latest()->take(10)->get();

        // 1. Platform Telemetry & Runtime Health
        $systemTelemetry = [
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version(),
            'dbDriver' => strtoupper(config('database.default')),
            'environment' => strtoupper(app()->environment()),
            'serverTime' => now()->translatedFormat('d M Y H:i:s'),
            'uptimeStatus' => 'Optimal (SSOT Online)',
        ];

        // 2. Observabilitas Mesin AI (Gemini AI Scheduler & Rule Extractor)
        $aiObservability = [
            'aiAuditCount' => AuditLog::where(function ($q) {
                $q->where('action', 'like', '%ai%')
                  ->orWhere('description', 'like', '%AI%')
                  ->orWhere('description', 'like', '%Gemini%');
            })->count(),
            'aiRulesCount' => AcademicRuleSet::where('source_type', 'like', '%ai%')->count(),
            'aiSchedulesCount' => ApplicationLog::whereNotNull('schedule_milestones')->count(),
            'activeModel' => config('services.gemini.model', 'gemini-1.5-flash'),
            'geminiStatus' => config('services.gemini.api_key') ? 'API Live (Key Terpasang)' : 'Deterministic Hybrid (Mock/Sim Active)',
        ];

        // 3. Multi-Institution Matrix (Pengawasan Antar-Kampus)
        $institutionsList = Institution::withCount('programs')
            ->with(['programs' => function ($q) {
                $q->withCount('studentProfiles');
            }])
            ->get()
            ->map(function ($inst) {
                $inst->total_students = $inst->programs->sum('student_profiles_count');
                return $inst;
            });

        // 4. Mitra Industri Matrix
        $companiesList = Company::withCount(['opportunities'])
            ->latest()
            ->take(6)
            ->get();

        // 5. Funnel Pipeline Lamaran MBKM Nasional (Untuk Grafik Sistem)
        $pipelineFunnel = [
            'katalog' => $totalOpportunities,
            'saved' => $totalSaved,
            'dicatat' => ApplicationLog::where('status', ApplicationLog::STATUS_DICATAT)->count(),
            'proses' => ApplicationLog::whereIn('status', [
                ApplicationLog::STATUS_DIAJUKAN,
                ApplicationLog::STATUS_REVIEW,
                ApplicationLog::STATUS_WAWANCARA,
                ApplicationLog::STATUS_PROSES
            ])->count(),
            'diterima' => ApplicationLog::where('status', ApplicationLog::STATUS_DITERIMA)->count(),
            'approved_dosen' => ApplicationLog::where('status', ApplicationLog::STATUS_APPROVED_DOSEN)->count(),
            'selesai' => ApplicationLog::where('status', ApplicationLog::STATUS_SELESAI)->count(),
        ];

        // 6. Distribusi Sektor Industri Mitra (Untuk Grafik Donat/Bar)
        $industrySectors = Company::select('industry', DB::raw('count(*) as count'))
            ->groupBy('industry')
            ->pluck('count', 'industry')
            ->toArray();

        // 7. System Health Diagnostics (1-Click Audit & Consistency Checker)
        $diagnostics = [
            'expiredActiveOpps' => Opportunity::where('application_deadline', '<', now()->toDateString())->where('status', 'aktif')->count(),
            'pendingVerifications' => DB::table('opportunity_programs')->where('verification_status', 'menunggu')->count(),
            'unlinkedStudents' => StudentProfile::whereNull('program_id')->count(),
            'draftRuleSets' => AcademicRuleSet::where('status', 'draf')->count(),
        ];

        return view('dashboard.admin-sistem', [
            'user' => $user,
            'totalUsers' => $totalUsers,
            'totalInstitutions' => $totalInstitutions,
            'totalPrograms' => $totalPrograms,
            'totalCompanies' => $totalCompanies,
            'totalStudents' => $totalStudents,
            'totalOpportunities' => $totalOpportunities,
            'totalAuditLogs' => $totalAuditLogs,
            'totalSaved' => $totalSaved,
            'totalApplicationLogs' => $totalApplicationLogs,
            'recentUsers' => $recentUsers,
            'recentAuditLogs' => $recentAuditLogs,
            'systemTelemetry' => $systemTelemetry,
            'aiObservability' => $aiObservability,
            'institutionsList' => $institutionsList,
            'companiesList' => $companiesList,
            'pipelineFunnel' => $pipelineFunnel,
            'industrySectors' => $industrySectors,
            'diagnostics' => $diagnostics,
        ]);
    }
}
