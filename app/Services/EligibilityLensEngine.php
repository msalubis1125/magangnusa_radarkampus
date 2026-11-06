<?php

namespace App\Services;

use App\Models\AcademicRule;
use App\Models\AcademicRuleSet;
use App\Models\EligibilityEvaluation;
use App\Models\Opportunity;
use App\Models\StudentProfile;

class EligibilityLensEngine
{
    /**
     * Jalankan evaluasi deterministik kelayakan profil mahasiswa terhadap aturan akademik resmi.
     */
    public function evaluate(StudentProfile $profile, Opportunity $opportunity): EligibilityEvaluation
    {
        // 1. Tentukan program studi mahasiswa
        $programId = $profile->program_id;

        // 2. Ambil kumpulan aturan akademik aktif yang telah disahkan untuk prodi tersebut
        $ruleSet = AcademicRuleSet::with('rules')
            ->where('program_id', $programId)
            ->where('status', AcademicRuleSet::STATUS_APPROVED)
            ->latest('effective_date')
            ->first();

        $snapshot = [
            'nim' => $profile->nim,
            'program_id' => $profile->program_id,
            'program_name' => $profile->program?->name,
            'semester' => $profile->semester,
            'sks_completed' => $profile->sks_completed,
            'gpa' => (float) $profile->gpa,
            'academic_status' => $profile->academic_status,
        ];

        // Kasus Khusus: Jika aturan prodi belum disahkan / belum tersedia
        if (! $ruleSet || $ruleSet->rules->isEmpty()) {
            return EligibilityEvaluation::create([
                'user_id' => $profile->user_id,
                'opportunity_id' => $opportunity->id,
                'academic_rule_set_id' => $ruleSet?->id,
                'rule_version' => $ruleSet?->version ?? 'N/A',
                'overall_result' => EligibilityEvaluation::RESULT_NEEDS_CONFIRMATION,
                'overall_summary' => 'Aturan akademik untuk program studi ini belum lengkap atau belum disahkan oleh Admin Prodi. Diperlukan konfirmasi manual dengan koordinator magang prodi.',
                'profile_snapshot' => $snapshot,
                'evaluated_at' => now(),
            ]);
        }

        $items = [];
        $hasExplicitFail = false;
        $hasUnknown = false;

        foreach ($ruleSet->rules as $rule) {
            $evalItem = $this->evaluateRuleItem($rule, $profile);
            $items[] = $evalItem;

            if ($rule->is_mandatory) {
                if ($evalItem['result'] === 'fail') {
                    $hasExplicitFail = true;
                } elseif ($evalItem['result'] === 'unknown') {
                    $hasUnknown = true;
                }
            }
        }

        // Tentukan hasil keseluruhan secara deterministik (Section 7 Spesifikasi)
        if ($hasExplicitFail) {
            $overallResult = EligibilityEvaluation::RESULT_NOT_ELIGIBLE;
            $overallSummary = "Profil Anda belum memenuhi satu atau lebih syarat akademik wajib yang tercatat pada aturan versi {$ruleSet->version}.";
        } elseif ($hasUnknown) {
            $overallResult = EligibilityEvaluation::RESULT_NEEDS_CONFIRMATION;
            $overallSummary = "Terdapat data profil atau aturan wajib yang memerlukan konfirmasi lebih lanjut sebelum status kelayakan dapat dipastikan.";
        } else {
            $overallResult = EligibilityEvaluation::RESULT_ELIGIBLE;
            $overallSummary = "Profil Anda memenuhi seluruh aturan akademik yang tercatat pada versi {$ruleSet->version}. Catatan: Ini bukan jaminan izin final kampus atau jaminan diterima perusahaan.";
        }

        // Simpan evaluasi historis (tidak menimpa evaluasi lama)
        $evaluation = EligibilityEvaluation::create([
            'user_id' => $profile->user_id,
            'opportunity_id' => $opportunity->id,
            'academic_rule_set_id' => $ruleSet->id,
            'rule_version' => $ruleSet->version,
            'overall_result' => $overallResult,
            'overall_summary' => $overallSummary,
            'profile_snapshot' => $snapshot,
            'evaluated_at' => now(),
        ]);

        foreach ($items as $item) {
            $evaluation->items()->create($item);
        }

        return $evaluation;
    }

    /**
     * Evaluasi satu butir aturan terhadap data profil mahasiswa.
     */
    protected function evaluateRuleItem(AcademicRule $rule, StudentProfile $profile): array
    {
        $actualValue = null;
        $result = 'unknown';
        $reason = '';

        switch ($rule->rule_type) {
            case AcademicRule::TYPE_SKS_MIN:
                $actualValue = (string) $profile->sks_completed;
                $expected = (int) $rule->expected_value;
                $actual = (int) $profile->sks_completed;

                if ($profile->sks_completed === null) {
                    $result = 'unknown';
                    $reason = 'Data SKS mahasiswa belum terisi di profil.';
                } elseif ($actual >= $expected) {
                    $result = 'pass';
                    $reason = "SKS kumulatif Anda ({$actual} SKS) telah memenuhi syarat minimal prodi ({$expected} SKS).";
                } else {
                    $result = 'fail';
                    $shortage = $expected - $actual;
                    $reason = "SKS kumulatif Anda ({$actual} SKS) belum mencapai syarat minimal ({$expected} SKS). Kurang {$shortage} SKS.";
                }
                break;

            case AcademicRule::TYPE_SEMESTER_MIN:
                $actualValue = (string) $profile->semester;
                $expected = (int) $rule->expected_value;
                $actual = (int) $profile->semester;

                if ($profile->semester === null) {
                    $result = 'unknown';
                    $reason = 'Data semester aktif belum terisi di profil.';
                } elseif ($actual >= $expected) {
                    $result = 'pass';
                    $reason = "Semester aktif Anda (Semester {$actual}) memenuhi syarat minimal prodi (Semester {$expected}).";
                } else {
                    $result = 'fail';
                    $reason = "Semester aktif Anda (Semester {$actual}) belum mencapai syarat minimal (Semester {$expected}).";
                }
                break;

            case AcademicRule::TYPE_GPA_MIN:
                $actualValue = number_format($profile->gpa ?? 0, 2);
                $expected = (float) $rule->expected_value;
                $actual = (float) $profile->gpa;

                if ($profile->gpa === null) {
                    $result = 'unknown';
                    $reason = 'Data IPK belum terisi di profil.';
                } elseif ($actual >= $expected) {
                    $result = 'pass';
                    $reason = "IPK Anda (" . number_format($actual, 2) . ") memenuhi batas minimal (" . number_format($expected, 2) . ").";
                } else {
                    $result = 'fail';
                    $reason = "IPK Anda (" . number_format($actual, 2) . ") berada di bawah batas minimal (" . number_format($expected, 2) . ").";
                }
                break;

            case AcademicRule::TYPE_ACADEMIC_STATUS:
                $actualValue = (string) $profile->academic_status;
                $expected = strtolower(trim($rule->expected_value));
                $actual = strtolower(trim($profile->academic_status));

                if (empty($profile->academic_status)) {
                    $result = 'unknown';
                    $reason = 'Status akademik mahasiswa tidak tercatat.';
                } elseif ($actual === $expected) {
                    $result = 'pass';
                    $reason = "Status kemahasiswaan Anda aktif di pangkalan data kampus.";
                } else {
                    $result = 'fail';
                    $reason = "Status kemahasiswaan Anda ({$profile->academic_status}) tidak berstatus aktif.";
                }
                break;

            default:
                $result = 'unknown';
                $reason = 'Jenis aturan tidak dikenali oleh mesin evaluasi.';
                break;
        }

        return [
            'academic_rule_id' => $rule->id,
            'rule_type' => $rule->rule_type,
            'rule_label' => $rule->label,
            'operator' => $rule->operator,
            'expected_value' => $rule->expected_value,
            'actual_value' => $actualValue,
            'is_mandatory' => $rule->is_mandatory,
            'result' => $result,
            'reason' => $reason,
            'source_reference' => $rule->source_reference,
        ];
    }
}
