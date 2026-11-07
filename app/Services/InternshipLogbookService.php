<?php

namespace App\Services;

use App\Models\ApplicationLog;
use App\Models\InternshipLogbook;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class InternshipLogbookService
{
    /**
     * Mahasiswa mencatat aktivitas mingguan magang baru.
     */
    public function recordWeeklyLog(ApplicationLog $application, array $data, User $actor): InternshipLogbook
    {
        return DB::transaction(function () use ($application, $data, $actor) {
            $weekNumber = (int) ($data['week_number'] ?? $application->current_week_number);
            $hoursSpent = (int) ($data['hours_spent'] ?? 40);

            // Tentukan fase default jika tidak disertakan
            $phaseMilestone = $data['phase_milestone'] ?? $this->determinePhaseName($weekNumber);

            $logbook = InternshipLogbook::create([
                'application_log_id' => $application->id,
                'week_number' => $weekNumber,
                'activity_date' => $data['activity_date'] ?? now()->toDateString(),
                'hours_spent' => min(40, max(1, $hoursSpent)),
                'phase_milestone' => $phaseMilestone,
                'activity_title' => $data['activity_title'],
                'activity_description' => $data['activity_description'],
                'artifact_url' => $data['artifact_url'] ?? null,
                'competency_tags' => $data['competency_tags'] ?? ['Rekayasa Perangkat Lunak', 'Praktik Industri MBKM'],
                'mentor_status' => InternshipLogbook::MENTOR_STATUS_PENDING,
                'supervisor_status' => InternshipLogbook::SUPERVISOR_STATUS_PENDING,
            ]);

            // Hitung segel awal
            $logbook->update([
                'hash_sha256' => $logbook->computeSha256Seal(),
            ]);

            AuditService::log(
                'logbook_submitted_by_student',
                $logbook,
                "Mahasiswa mencatat logbook Minggu ke-{$weekNumber} ({$logbook->hours_spent} Jam): '{$logbook->activity_title}'",
                [
                    'week_number' => $weekNumber,
                    'hours_spent' => $logbook->hours_spent,
                    'phase' => $phaseMilestone,
                    'sha256_seal' => $logbook->hash_sha256,
                ],
                $actor
            );

            return $logbook;
        });
    }

    /**
     * Mentor industri menyetujui logbook, memberikan skor rating dan umpan balik supervisi.
     */
    public function approveByMentor(InternshipLogbook $logbook, int $rating, ?string $feedback, User $mentorActor): InternshipLogbook
    {
        return DB::transaction(function () use ($logbook, $rating, $feedback, $mentorActor) {
            $logbook->mentor_status = InternshipLogbook::MENTOR_STATUS_APPROVED;
            $logbook->mentor_rating = min(5, max(1, $rating));
            $logbook->mentor_feedback = $feedback ?: 'Kinerja dan deliverable mingguan telah diverifikasi sesuai ekspektasi tim engineering.';
            $logbook->mentor_approved_at = now();
            $logbook->hash_sha256 = $logbook->computeSha256Seal();
            $logbook->save();

            AuditService::log(
                'logbook_approved_by_mentor',
                $logbook,
                "Mentor Industri menyetujui logbook Minggu ke-{$logbook->week_number} dengan rating {$logbook->mentor_rating}/5 bintang.",
                [
                    'rating' => $logbook->mentor_rating,
                    'feedback' => $logbook->mentor_feedback,
                    'sha256_seal' => $logbook->hash_sha256,
                ],
                $mentorActor
            );

            return $logbook;
        });
    }

    /**
     * Mentor industri meminta mahasiswa melakukan revisi uraian/bukti logbook.
     */
    public function requestRevisionByMentor(InternshipLogbook $logbook, string $feedback, User $mentorActor): InternshipLogbook
    {
        return DB::transaction(function () use ($logbook, $feedback, $mentorActor) {
            $logbook->mentor_status = InternshipLogbook::MENTOR_STATUS_REVISION;
            $logbook->mentor_feedback = $feedback;
            $logbook->hash_sha256 = $logbook->computeSha256Seal();
            $logbook->save();

            AuditService::log(
                'logbook_revision_requested_by_mentor',
                $logbook,
                "Mentor Industri meminta perbaikan pada logbook Minggu ke-{$logbook->week_number}: '{$feedback}'",
                [
                    'feedback' => $feedback,
                ],
                $mentorActor
            );

            return $logbook;
        });
    }

    /**
     * Dosen Pembimbing memvalidasi ketercapaian Capaian Pembelajaran Lulusan (CPL) 20 SKS.
     */
    public function validateBySupervisor(InternshipLogbook $logbook, ?string $academicNotes, User $supervisorActor): InternshipLogbook
    {
        return DB::transaction(function () use ($logbook, $academicNotes, $supervisorActor) {
            $logbook->supervisor_status = InternshipLogbook::SUPERVISOR_STATUS_VALIDATED;
            $logbook->supervisor_feedback = $academicNotes ?: 'Tervalidasi memenuhi Capaian Pembelajaran Lulusan (CPL) program studi STEI ITB.';
            $logbook->supervisor_validated_at = now();
            $logbook->hash_sha256 = $logbook->computeSha256Seal();
            $logbook->save();

            AuditService::log(
                'logbook_validated_by_supervisor',
                $logbook,
                "Dosen Pembimbing memvalidasi CPL akademik pada logbook Minggu ke-{$logbook->week_number} [Segel Final SHA-256 Terkunci].",
                [
                    'supervisor_status' => 'validated',
                    'academic_notes' => $logbook->supervisor_feedback,
                    'sha256_seal' => $logbook->hash_sha256,
                ],
                $supervisorActor
            );

            return $logbook;
        });
    }

    /**
     * Kalkulasi ringkasan metrik 960 jam dan kesiapan audit statuter.
     */
    public function getSummaryMetrics(ApplicationLog $application): array
    {
        $logbooks = $application->logbooks()->get();

        $totalLoggedHours = (int) $logbooks->sum('hours_spent');
        $approvedHours = (int) $logbooks->where('mentor_status', InternshipLogbook::MENTOR_STATUS_APPROVED)->sum('hours_spent');
        $validatedHours = (int) $logbooks->where('supervisor_status', InternshipLogbook::SUPERVISOR_STATUS_VALIDATED)->sum('hours_spent');
        $targetHours = 960; // 24 Minggu x 40 Jam

        $progressPercentage = $targetHours > 0 ? min(100.0, round(($approvedHours / $targetHours) * 100, 1)) : 0.0;
        $sksEquivalent = round(($approvedHours / $targetHours) * 20, 1);

        $currentWeek = (int) $application->current_week_number;
        $totalApprovedWeeks = $logbooks->where('mentor_status', InternshipLogbook::MENTOR_STATUS_APPROVED)->count();

        // Tentukan status ritme magang
        $rhythmStatus = 'RITME OPTIMAL (ON TRACK)';
        $rhythmColor = 'emerald';
        if ($totalLoggedHours < ($currentWeek * 30)) {
            $rhythmStatus = 'TERLAMBAT INPUT LOGBOOK';
            $rhythmColor = 'amber';
        } elseif ($approvedHours >= 960 && $validatedHours >= 960) {
            $rhythmStatus = 'SELESAI PENUH (20 SKS MEMENUHI)';
            $rhythmColor = 'blue';
        }

        return [
            'total_logged_hours' => $totalLoggedHours,
            'approved_hours' => $approvedHours,
            'validated_hours' => $validatedHours,
            'target_hours' => $targetHours,
            'remaining_hours' => max(0, $targetHours - $approvedHours),
            'progress_percentage' => $progressPercentage,
            'sks_equivalent' => $sksEquivalent,
            'current_week' => $currentWeek,
            'total_approved_weeks' => $totalApprovedWeeks,
            'rhythm_status' => $rhythmStatus,
            'rhythm_color' => $rhythmColor,
            'pmk_128_eligible' => $approvedHours >= 800, // Memenuhi batas minimal jam magang untuk Super Tax Deduction
        ];
    }

    /**
     * Petakan minggu kerja ke dalam 5 Fase Standar Gemini AI Scheduler.
     */
    public function determinePhaseName(int $week): string
    {
        return match (true) {
            $week <= 4 => 'Fase 1: Onboarding, Orientasi Arsitektur & Lingkungan Rekayasa',
            $week <= 10 => 'Fase 2: Implementasi Layanan Backend & Modul Basis Data',
            $week <= 16 => 'Fase 3: Integrasi Sistem Pihak Ketiga & Midterm Review MBKM',
            $week <= 20 => 'Fase 4: Optimasi Performa, Stress Testing & Pipeline CI/CD',
            default => 'Fase 5: Final Handover, Diseminasi Ilmiah & Sidang Magang',
        };
    }
}
