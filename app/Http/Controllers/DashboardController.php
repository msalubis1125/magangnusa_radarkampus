<?php

namespace App\Http\Controllers;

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
use Illuminate\Http\Request;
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

        $applicationLogs = ApplicationLog::with(['opportunity.company'])
            ->where('user_id', $user->id)
            ->latest('updated_at')
            ->take(4)
            ->get();
        $applicationLogsCount = ApplicationLog::where('user_id', $user->id)->count();

        $latestEvaluations = EligibilityEvaluation::with(['opportunity.company'])
            ->where('user_id', $user->id)
            ->latest('evaluated_at')
            ->take(3)
            ->get();

        // Lowongan Rekomendasi Terverifikasi untuk Prodi Mahasiswa
        $recommendedOpportunities = collect();
        if ($profile && $profile->program_id) {
            $recommendedOpportunities = Opportunity::with(['company', 'programs'])
                ->where('status', Opportunity::STATUS_ACTIVE)
                ->whereHas('programs', function ($q) use ($profile) {
                    $q->where('programs.id', $profile->program_id)
                      ->where('opportunity_programs.verification_status', 'disetujui');
                })
                ->latest()
                ->take(3)
                ->get();
        }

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
     * Dashboard untuk Admin Sistem
     */
    public function adminSistem(Request $request): View
    {
        $user = $request->user();

        $totalUsers = User::count();
        $totalInstitutions = Institution::count();
        $totalPrograms = Program::count();
        $totalCompanies = Company::count();
        $totalStudents = StudentProfile::count();
        $totalAuditLogs = AuditLog::count();
        $totalSaved = SavedOpportunity::count();
        $totalApplicationLogs = ApplicationLog::count();

        $recentUsers = User::latest()->take(5)->get();
        $recentAuditLogs = AuditLog::with('user')->latest()->take(8)->get();

        return view('dashboard.admin-sistem', [
            'user' => $user,
            'totalUsers' => $totalUsers,
            'totalInstitutions' => $totalInstitutions,
            'totalPrograms' => $totalPrograms,
            'totalCompanies' => $totalCompanies,
            'totalStudents' => $totalStudents,
            'totalAuditLogs' => $totalAuditLogs,
            'totalSaved' => $totalSaved,
            'totalApplicationLogs' => $totalApplicationLogs,
            'recentUsers' => $recentUsers,
            'recentAuditLogs' => $recentAuditLogs,
        ]);
    }
}
