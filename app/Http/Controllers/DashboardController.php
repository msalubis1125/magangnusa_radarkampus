<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Institution;
use App\Models\Membership;
use App\Models\Program;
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

        return view('dashboard.mahasiswa', [
            'user' => $user,
            'profile' => $profile,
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

        return view('dashboard.admin-prodi', [
            'user' => $user,
            'membership' => $membership,
            'program' => $program,
            'institution' => $institution,
            'studentCount' => $studentCount,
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

        return view('dashboard.perusahaan', [
            'user' => $user,
            'membership' => $membership,
            'company' => $company,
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

        $recentUsers = User::latest()->take(5)->get();

        return view('dashboard.admin-sistem', [
            'user' => $user,
            'totalUsers' => $totalUsers,
            'totalInstitutions' => $totalInstitutions,
            'totalPrograms' => $totalPrograms,
            'totalCompanies' => $totalCompanies,
            'totalStudents' => $totalStudents,
            'recentUsers' => $recentUsers,
        ]);
    }
}
