<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\ApplicationLog;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupervisorApprovalController extends Controller
{
    /**
     * Halaman Konfirmasi & Persetujuan Dosen Pembimbing ITB (Magic Link).
     */
    public function review(string $token): View
    {
        $application = ApplicationLog::with([
            'user.studentProfile.program.institution',
            'opportunity.company',
            'supervisor'
        ])
        ->where('verification_token', $token)
        ->firstOrFail();

        return view('academic.supervisor-approval', [
            'application' => $application,
            'token' => $token,
        ]);
    }

    /**
     * Dosen Pembimbing menyetujui magang & menerbitkan surat tugas bertanda tangan digital.
     */
    public function approve(string $token, Request $request): RedirectResponse
    {
        $application = ApplicationLog::with(['user', 'opportunity.company'])
            ->where('verification_token', $token)
            ->firstOrFail();

        $validated = $request->validate([
            'supervisor_notes' => 'nullable|string|max:1000',
        ]);

        $officialNumber = 'No. ' . rand(110, 990) . '/IT1.C01/PP/' . date('Y');

        $application->update([
            'status' => ApplicationLog::STATUS_APPROVED_DOSEN,
            'official_letter_number' => $officialNumber,
            'supervisor_approved_at' => now(),
            'supervisor_notes' => $validated['supervisor_notes'] ?? 'Disetujui untuk ekuivalensi 20 SKS MBKM Magang Industri.',
            'supervisor_id' => auth()->id() ?? $application->supervisor_id,
        ]);

        AuditService::log(
            'supervisor_approved_internship',
            $application,
            "Dosen Pembimbing ITB resmi menyetujui magang mahasiswa {$application->user->name} di {$application->opportunity->company->name} ({$officialNumber})",
            [
                'application_id' => $application->id,
                'letter_number' => $officialNumber,
                'approved_at' => now()->toIso8601String(),
            ],
            $request->user()
        );

        return redirect()->route('surat.tugas', $token)
            ->with('success', "Surat Tugas Magang Resmi ITB ({$officialNumber}) berhasil diterbitkan dengan tanda tangan digital!");
    }

    /**
     * Halaman Cetak Surat Tugas Magang Resmi ITB (Publicly Verifiable via QR).
     */
    public function officialLetter(string $token): View
    {
        $application = ApplicationLog::with([
            'user.studentProfile.program.institution',
            'opportunity.company',
            'supervisor'
        ])
        ->where('verification_token', $token)
        ->firstOrFail();

        return view('academic.official-letter', [
            'application' => $application,
            'token' => $token,
        ]);
    }

    /**
     * Form publik untuk memeriksa keabsahan surat tugas magang via token atau nomor surat.
     */
    public function verifyLookup(Request $request): RedirectResponse
    {
        $query = trim($request->input('token_or_number', ''));

        if (empty($query)) {
            return back()->with('error', 'Silakan masukkan nomor surat tugas atau kode token verifikasi.');
        }

        $application = ApplicationLog::where('verification_token', $query)
            ->orWhere('official_letter_number', $query)
            ->orWhere('official_letter_number', 'LIKE', '%' . $query . '%')
            ->first();

        if (! $application || ! $application->verification_token) {
            return back()->with('error', "Dokumen tugas magang dengan kode atau nomor '{$query}' tidak ditemukan dalam pangkalan data resmi ITB.");
        }

        return redirect()->route('surat.tugas', $application->verification_token);
    }
}
