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
        $approvedAt = now();
        $nim = $application->user->studentProfile?->nim ?? 'NIM';

        // Pembangkitan Segel Kriptografis SHA-256 (Standar Tamper-Evident Legal Seal)
        $payloadToSeal = implode('|', [
            $application->id,
            $officialNumber,
            $nim,
            $application->opportunity_id,
            $application->opportunity->company_id,
            $approvedAt->toIso8601String(),
            config('app.key'),
        ]);
        $digitalSealSha256 = hash('sha256', $payloadToSeal);

        $application->update([
            'status' => ApplicationLog::STATUS_APPROVED_DOSEN,
            'official_letter_number' => $officialNumber,
            'digital_seal_sha256' => $digitalSealSha256,
            'supervisor_approved_at' => $approvedAt,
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
                'digital_seal_sha256' => $digitalSealSha256,
                'approved_at' => $approvedAt->toIso8601String(),
            ],
            $request->user()
        );

        return redirect()->route('surat.tugas', $token)
            ->with('success', "Surat Tugas Magang Resmi ITB ({$officialNumber}) berhasil diterbitkan dengan tanda tangan digital dan segel kriptografi SHA-256!");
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
            return back()->with('error', 'Silakan masukkan nomor surat tugas, kode token verifikasi, atau segel SHA-256.');
        }

        $application = ApplicationLog::where('verification_token', $query)
            ->orWhere('official_letter_number', $query)
            ->orWhere('digital_seal_sha256', $query)
            ->orWhere('official_letter_number', 'LIKE', '%' . $query . '%')
            ->first();

        if (! $application || ! $application->verification_token) {
            return back()->with('error', "Dokumen tugas magang dengan kode, nomor, atau segel hash '{$query}' tidak ditemukan dalam pangkalan data resmi terverifikasi.");
        }

        return redirect()->route('surat.tugas', $application->verification_token);
    }
}
