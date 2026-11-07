<?php

namespace App\Services;

use App\Models\AcademicGradeConversion;
use App\Models\ApplicationLog;
use App\Models\InternshipFinalEvaluation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AcademicConversionService
{
    /**
     * Mentor industri mencatat evaluasi kinerja 360 derajat (Bobot 60%).
     */
    public function recordMentorEvaluation(ApplicationLog $application, array $data, User $actor): InternshipFinalEvaluation
    {
        return DB::transaction(function () use ($application, $data, $actor) {
            $evaluation = InternshipFinalEvaluation::firstOrNew([
                'application_log_id' => $application->id,
            ]);

            $tech = (float) ($data['mentor_technical_score'] ?? 90.0);
            $prob = (float) ($data['mentor_problem_solving_score'] ?? 88.0);
            $disc = (float) ($data['mentor_discipline_score'] ?? 95.0);
            $comm = (float) ($data['mentor_communication_score'] ?? 92.0);

            $mentorScore = round(($tech * 0.35) + ($prob * 0.25) + ($disc * 0.20) + ($comm * 0.20), 2);

            $evaluation->fill([
                'mentor_id' => $actor->id,
                'mentor_technical_score' => $tech,
                'mentor_problem_solving_score' => $prob,
                'mentor_discipline_score' => $disc,
                'mentor_communication_score' => $comm,
                'mentor_score' => $mentorScore,
                'mentor_notes' => $data['mentor_notes'] ?? 'Mahasiswa menunjukkan etos kerja engineering yang prima, mampu menyelesaikan deliverable sprint tepat waktu, dan sangat adaptif.',
                'mentor_return_offer' => (bool) ($data['mentor_return_offer'] ?? false),
                'mentor_submitted_at' => now(),
                'status' => InternshipFinalEvaluation::STATUS_SUBMITTED_MENTOR,
            ]);

            $evaluation->save();

            AuditService::log(
                'internship_mentor_evaluation_submitted',
                $evaluation,
                "Mentor industri ({$actor->name}) mencatat evaluasi akhir mahasiswa {$application->user->name} dengan nilai {$mentorScore} (Bobot 60%)",
                [
                    'mentor_score' => $mentorScore,
                    'technical' => $tech,
                    'problem_solving' => $prob,
                    'discipline' => $disc,
                    'communication' => $comm,
                    'return_offer' => $evaluation->mentor_return_offer,
                ],
                $actor
            );

            return $evaluation;
        });
    }

    /**
     * Dosen Pembimbing memvalidasi CPL, mengesahkan nilai akhir komposit, dan menerbitkan ekuivalensi 20 SKS.
     */
    public function finalizeSupervisorEvaluation(ApplicationLog $application, array $data, User $actor): InternshipFinalEvaluation
    {
        return DB::transaction(function () use ($application, $data, $actor) {
            $evaluation = InternshipFinalEvaluation::firstOrNew([
                'application_log_id' => $application->id,
            ]);

            $rep = (float) ($data['supervisor_report_score'] ?? 92.0);
            $cpl = (float) ($data['supervisor_cpl_score'] ?? 90.0);
            $log = (float) ($data['supervisor_logbook_score'] ?? 95.0);

            $supervisorScore = round(($rep * 0.40) + ($cpl * 0.35) + ($log * 0.25), 2);

            $mentorScore = $evaluation->mentor_score ?? 90.0;
            $finalScore = round(($mentorScore * 0.60) + ($supervisorScore * 0.40), 2);

            $gradeInfo = InternshipFinalEvaluation::determineGradeLetterAndPoint($finalScore);

            $institutionCode = $application->user->studentProfile?->program?->institution?->code ?? 'KAMPUS';
            $officialTranscriptNumber = 'TR-' . strtoupper($institutionCode) . '/MBKM/' . date('Y') . '/' . str_pad($application->id, 4, '0', STR_PAD_LEFT);

            $evaluation->fill([
                'supervisor_id' => $actor->id,
                'supervisor_report_score' => $rep,
                'supervisor_cpl_score' => $cpl,
                'supervisor_logbook_score' => $log,
                'supervisor_score' => $supervisorScore,
                'supervisor_notes' => $data['supervisor_notes'] ?? 'Laporan akhir komprehensif telah ditinjau dan memenuhi seluruh Capaian Pembelajaran Lulusan (CPL) program studi. Berkas logbook 960 jam lengkap dan sah.',
                'supervisor_validated_at' => now(),
                'final_score' => $finalScore,
                'final_grade_letter' => $gradeInfo['letter'],
                'final_grade_point' => $gradeInfo['point'],
                'status' => InternshipFinalEvaluation::STATUS_FINALIZED,
                'official_transcript_number' => $officialTranscriptNumber,
            ]);

            $evaluation->transcript_seal_sha256 = $evaluation->generateTranscriptSeal();
            $evaluation->save();

            // Ubah status lamaran menjadi selesai resmi
            $application->update([
                'status' => ApplicationLog::STATUS_SELESAI,
            ]);

            // Buat paket konversi 20 SKS
            $this->generateAcademicGradeConversions($application, $evaluation);

            AuditService::log(
                'internship_transcript_finalized',
                $evaluation,
                "Dosen Pembimbing ({$actor->name}) mengesahkan nilai akhir komposit ({$finalScore} - {$gradeInfo['letter']}) dan menerbitkan Transkrip 20 SKS ({$officialTranscriptNumber})",
                [
                    'official_transcript_number' => $officialTranscriptNumber,
                    'final_score' => $finalScore,
                    'final_grade_letter' => $gradeInfo['letter'],
                    'final_grade_point' => $gradeInfo['point'],
                    'sha256_seal' => $evaluation->transcript_seal_sha256,
                ],
                $actor
            );

            return $evaluation;
        });
    }

    /**
     * Membangun daftar 5 matakuliah ekuivalensi (Total 20 SKS) berstandar kurikulum MBKM Dikti.
     */
    protected function generateAcademicGradeConversions(ApplicationLog $application, InternshipFinalEvaluation $evaluation): void
    {
        // Bersihkan konversi sebelumnya jika ada revisi
        AcademicGradeConversion::where('internship_final_evaluation_id', $evaluation->id)->delete();

        $programName = strtolower($application->user->studentProfile?->program?->name ?? '');
        $institutionCode = strtoupper($application->user->studentProfile?->program?->institution?->code ?? 'ITB');

        $courses = $this->resolveCourseCurriculum($institutionCode, $programName, $evaluation);

        foreach ($courses as $c) {
            $conversion = AcademicGradeConversion::create([
                'internship_final_evaluation_id' => $evaluation->id,
                'application_log_id' => $application->id,
                'course_code' => $c['code'],
                'course_name' => $c['name'],
                'sks' => $c['sks'],
                'numerical_score' => $c['score'],
                'grade_letter' => $c['grade_letter'],
                'grade_point' => $c['grade_point'],
                'cpl_description' => $c['cpl'],
            ]);

            $conversion->update([
                'hash_sha256' => $conversion->computeCourseSeal(),
            ]);
        }
    }

    /**
     * Menyusun kurikulum 20 SKS spesifik prodi/kampus.
     */
    protected function resolveCourseCurriculum(string $institutionCode, string $programName, InternshipFinalEvaluation $eval): array
    {
        $tech = $eval->mentor_technical_score ?? $eval->final_score;
        $prob = $eval->mentor_problem_solving_score ?? $eval->final_score;
        $comm = $eval->mentor_communication_score ?? $eval->final_score;
        $rep = $eval->supervisor_report_score ?? $eval->final_score;
        $base = $eval->final_score;

        if (str_contains($programName, 'sistem informasi') || $institutionCode === 'UIN-SUSKA') {
            $rawList = [
                [
                    'code' => 'SI4091',
                    'name' => 'Praktik Sistem Informasi Industri',
                    'sks' => 6,
                    'score' => round(($tech * 0.6) + ($rep * 0.4), 1),
                    'cpl' => 'Mampu mengimplementasikan solusi sistem informasi skala enterprise pada mitra industri.',
                ],
                [
                    'code' => 'SI4092',
                    'name' => 'Tata Kelola & Analisis Sistem Enterprise',
                    'sks' => 4,
                    'score' => round(($prob * 0.6) + ($base * 0.4), 1),
                    'cpl' => 'Mampu menganalisis alur bisnis dan kepatuhan tata kelola teknologi informasi organisasi.',
                ],
                [
                    'code' => 'SI4093',
                    'name' => 'Komunikasi Bisnis & Manajemen Proyek TI',
                    'sks' => 3,
                    'score' => round(($comm * 0.7) + ($base * 0.3), 1),
                    'cpl' => 'Mampu mengomunikasikan deliverable proyek dan berkolaborasi dalam tim multidisiplin.',
                ],
                [
                    'code' => 'SI4094',
                    'name' => 'Kapita Selekta Transformasi Digital',
                    'sks' => 4,
                    'score' => round(($base * 0.8) + ($prob * 0.2), 1),
                    'cpl' => 'Mampu mengidentifikasi tren disrupsi digital dan inovasi proses bisnis terkini.',
                ],
                [
                    'code' => 'SI4095',
                    'name' => 'Evaluasi Kinerja & Portofolio Magang Mandiri',
                    'sks' => 3,
                    'score' => round(($rep * 0.7) + ($base * 0.3), 1),
                    'cpl' => 'Mampu menyusun dokumentasi portofolio rekayasa sistem yang dapat dipertanggungjawabkan.',
                ],
            ];
        } else {
            // Default Kurikulum STEI ITB / Informatika (Permendikbud 3/2020)
            $rawList = [
                [
                    'code' => 'IF4091',
                    'name' => 'Proyek Rekayasa Perangkat Lunak Industri',
                    'sks' => 6,
                    'score' => round(($tech * 0.65) + ($rep * 0.35), 1),
                    'cpl' => 'Mampu merancang, merekayasa, dan menguji modul perangkat lunak skala produksi industri.',
                ],
                [
                    'code' => 'IF4092',
                    'name' => 'Praktik Rekayasa Cloud & Infrastruktur Modern',
                    'sks' => 4,
                    'score' => round(($prob * 0.6) + ($base * 0.4), 1),
                    'cpl' => 'Mampu menerapkan kaidah rekayasa cloud terdistribusi, CI/CD, dan ketahanan sistem produksi.',
                ],
                [
                    'code' => 'IF4093',
                    'name' => 'Komunikasi Profesional & Etika Kerja Rekayasa',
                    'sks' => 3,
                    'score' => round(($comm * 0.7) + ($base * 0.3), 1),
                    'cpl' => 'Mampu berinteraksi secara profesional, menyampaikan ide rekayasa, dan menjunjung etika keteknikan.',
                ],
                [
                    'code' => 'IF4094',
                    'name' => 'Kapita Selekta Industri Teknologi Informasi',
                    'sks' => 4,
                    'score' => round(($base * 0.7) + ($prob * 0.3), 1),
                    'cpl' => 'Mampu menganalisis lanskap teknologi industri dan arsitektur piranti lunak enterprise.',
                ],
                [
                    'code' => 'IF4095',
                    'name' => 'Kolokium & Luaran Magang Mandiri',
                    'sks' => 3,
                    'score' => round(($rep * 0.7) + ($base * 0.3), 1),
                    'cpl' => 'Mampu mempresentasikan luaran kerja nyata dan mempertanggungjawabkan hasil karya magang.',
                ],
            ];
        }

        return array_map(function ($item) {
            $score = min(100.0, max(0.0, $item['score']));
            $grade = InternshipFinalEvaluation::determineGradeLetterAndPoint($score);
            return [
                'code' => $item['code'],
                'name' => $item['name'],
                'sks' => $item['sks'],
                'score' => $score,
                'grade_letter' => $grade['letter'],
                'grade_point' => $grade['point'],
                'cpl' => $item['cpl'],
            ];
        }, $rawList);
    }
}
