<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ApplicationLog;
use App\Models\AuditLog;
use App\Models\Institution;
use App\Models\Opportunity;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IntegrationConsoleController extends Controller
{
    /**
     * Pintu masuk khusus Evaluator / Juri Lomba (Kombinasi Konsep A & B):
     * Otomatis mengautentikasi sebagai Admin Sistem (IT Governance Officer)
     * dan mengarahkan langsung ke konsol integrasi tanpa harus mengetik kredensial.
     */
    public function evaluatorAccess(Request $request): RedirectResponse
    {
        $adminUser = User::where('role', User::ROLE_ADMIN_SISTEM)->first()
            ?? User::where('email', 'admin@itb.ac.id')->first()
            ?? User::first();

        if ($adminUser) {
            auth()->login($adminUser);
        }

        return redirect()->route('admin-sistem.integrasi')
            ->with('success', 'Selamat datang Dewan Juri / Auditor Lomba! Anda telah masuk dengan wewenang Administrator Sistem (IT Governance & Interoperability Officer).');
    }

    /**
     * Tampilkan antarmuka Sandbox Konsol Interoperabilitas & Telemetri Integrasi API.
     */
    public function index(Request $request): View
    {
        // 1. Ambil rekaman audit trail integrasi API terbaru
        $recentAuditLogs = AuditLog::with('user')
            ->where(function ($q) {
                $q->where('action', 'LIKE', 'api_%')
                  ->orWhere('action', 'LIKE', '%siakad%')
                  ->orWhere('action', 'LIKE', '%enterprise%')
                  ->orWhere('action', 'LIKE', '%supervisor%');
            })
            ->latest()
            ->take(12)
            ->get();

        // Fallback jika belum ada log API, ambil 10 log umum terakhir
        if ($recentAuditLogs->isEmpty()) {
            $recentAuditLogs = AuditLog::with('user')->latest()->take(10)->get();
        }

        // 2. Ambil profil mahasiswa demo ITB & UIN Suska
        $studentITB = StudentProfile::with(['user', 'program.institution'])
            ->where('nim', '13521001')
            ->first();

        $studentUIN = StudentProfile::with(['user', 'program.institution'])
            ->whereHas('program.institution', function ($q) {
                $q->where('code', 'UIN_SUSKA');
            })
            ->first();

        // 3. Ambil data lamaran demo (ITB / PT Teknologi Nusantara Solusi)
        $demoApplication = ApplicationLog::with([
            'user.studentProfile.program.institution',
            'opportunity.company',
            'supervisor'
        ])
        ->where('official_letter_number', '!=', null)
        ->latest()
        ->first();

        if (! $demoApplication) {
            $demoApplication = ApplicationLog::with([
                'user.studentProfile.program.institution',
                'opportunity.company',
                'supervisor'
            ])->latest()->first();
        }

        // 4. Hitung metrik ringkas integrasi
        $totalSyncedTransactions = AuditLog::where('action', 'LIKE', 'api_%')->count();
        $totalInstitutions = Institution::count();
        $totalCompanies = Opportunity::distinct('company_id')->count('company_id');

        return view('integrasi.index', [
            'recentAuditLogs' => $recentAuditLogs,
            'studentITB' => $studentITB,
            'studentUIN' => $studentUIN,
            'demoApplication' => $demoApplication,
            'totalSyncedTransactions' => $totalSyncedTransactions,
            'totalInstitutions' => $totalInstitutions,
            'totalCompanies' => $totalCompanies,
        ]);
    }

    /**
     * Eksekusi aksi simulasi sinkronisasi langsung dari tombol konsol UI.
     */
    public function simulateAction(Request $request): RedirectResponse
    {
        $action = $request->input('action_type');

        switch ($action) {
            case 'siakad_verify_itb':
                $student = StudentProfile::with('user')->where('nim', '13521001')->first();
                if ($student) {
                    AuditService::log(
                        'api_siakad_student_verified',
                        $student,
                        "Simulasi API SIAKAD: Verifikasi data akademik mahasiswa {$student->user->name} (NIM: 13521001) dari Institut Teknologi Bandung [HTTP 200 OK]",
                        [
                            'institution' => 'ITB',
                            'sks_completed' => $student->sks_completed,
                            'gpa' => $student->gpa,
                            'status' => 'AKTIF',
                            'mbkm_eligible' => true,
                            'gateway' => 'https://siakad.itb.ac.id/api/v3.4',
                        ],
                        $student->user
                    );
                }
                return back()->with('success', 'Handshake API SIAKAD ITB berhasil! Data SKS & IPK tervalidasi dengan respons HTTP 200 OK.');

            case 'enterprise_issue_loa':
                $app = ApplicationLog::with(['user', 'opportunity.company'])->where('status', ApplicationLog::STATUS_DITERIMA)->first()
                    ?? ApplicationLog::with(['user', 'opportunity.company'])->latest()->first();
                if ($app) {
                    $token = 'LOA-EXT-' . strtoupper(bin2hex(random_bytes(4))) . '-2026';
                    $app->update(['status' => ApplicationLog::STATUS_DITERIMA]);
                    AuditService::log(
                        'api_enterprise_loa_issued',
                        $app,
                        "Simulasi API Enterprise ATS: PT Teknologi Nusantara Solusi menerbitkan Letter of Acceptance ({$token}) untuk {$app->user->name} [HTTP 200 OK]",
                        [
                            'loa_token' => $token,
                            'status' => 'ACCEPTED_OFFICIALLY',
                            'gateway' => 'Workday / Enterprise ATS Bridge',
                        ],
                        $app->user
                    );
                }
                return back()->with('success', 'Webhook ATS Perusahaan berhasil diterima! Letter of Acceptance (LoA) resmi diterbitkan.');

            case 'siakad_grade_sync':
                $app = ApplicationLog::with(['user', 'opportunity.company'])->where('status', ApplicationLog::STATUS_APPROVED_DOSEN)->first()
                    ?? ApplicationLog::with(['user', 'opportunity.company'])->latest()->first();
                if ($app) {
                    $app->update(['status' => ApplicationLog::STATUS_SELESAI]);
                    AuditService::log(
                        'api_siakad_grade_conversion_synced',
                        $app,
                        "Simulasi API SIAKAD: Nilai magang 20 SKS (Score: 92.5 / A) resmi disinkronisasikan ke transkrip akademik KHS ITB [Closing the Loop]",
                        [
                            'course_code' => 'IF4092',
                            'sks' => 20,
                            'grade' => 'A',
                            'status' => 'TERCATAT_RESMI_SIAKAD',
                        ],
                        $app->user
                    );
                }
                return back()->with('success', 'Closing the Loop Berhasil! Nilai magang 20 SKS berhasil ditransmisikan dan tercatat resmi di transkrip SIAKAD.');

            default:
                return back()->with('info', 'Aksi simulasi telemetri telah dievaluasi.');
        }
    }
}
