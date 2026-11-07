<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InternshipFinalEvaluation extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SUBMITTED_MENTOR = 'submitted_mentor';
    public const STATUS_FINALIZED = 'finalized';

    protected $fillable = [
        'application_log_id',
        'mentor_id',
        'mentor_technical_score',
        'mentor_problem_solving_score',
        'mentor_discipline_score',
        'mentor_communication_score',
        'mentor_score',
        'mentor_notes',
        'mentor_return_offer',
        'mentor_submitted_at',
        'supervisor_id',
        'supervisor_report_score',
        'supervisor_cpl_score',
        'supervisor_logbook_score',
        'supervisor_score',
        'supervisor_notes',
        'supervisor_validated_at',
        'final_score',
        'final_grade_letter',
        'final_grade_point',
        'status',
        'official_transcript_number',
        'transcript_seal_sha256',
    ];

    protected function casts(): array
    {
        return [
            'mentor_technical_score' => 'float',
            'mentor_problem_solving_score' => 'float',
            'mentor_discipline_score' => 'float',
            'mentor_communication_score' => 'float',
            'mentor_score' => 'float',
            'mentor_return_offer' => 'boolean',
            'mentor_submitted_at' => 'datetime',
            'supervisor_report_score' => 'float',
            'supervisor_cpl_score' => 'float',
            'supervisor_logbook_score' => 'float',
            'supervisor_score' => 'float',
            'supervisor_validated_at' => 'datetime',
            'final_score' => 'float',
            'final_grade_point' => 'float',
        ];
    }

    public function applicationLog(): BelongsTo
    {
        return $this->belongsTo(ApplicationLog::class, 'application_log_id');
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function gradeConversions(): HasMany
    {
        return $this->hasMany(AcademicGradeConversion::class, 'internship_final_evaluation_id');
    }

    /**
     * Hitung Nilai Komposit Mentor (NM):
     * 35% Teknis + 25% Problem Solving + 20% Disiplin + 20% Komunikasi.
     */
    public function calculateMentorScore(): float
    {
        $tech = (float) $this->mentor_technical_score;
        $prob = (float) $this->mentor_problem_solving_score;
        $disc = (float) $this->mentor_discipline_score;
        $comm = (float) $this->mentor_communication_score;

        return round(($tech * 0.35) + ($prob * 0.25) + ($disc * 0.20) + ($comm * 0.20), 2);
    }

    /**
     * Hitung Nilai Komposit Dosen Pembimbing (ND):
     * 40% Laporan + 35% CPL + 25% Kedisiplinan Logbook.
     */
    public function calculateSupervisorScore(): float
    {
        $rep = (float) $this->supervisor_report_score;
        $cpl = (float) $this->supervisor_cpl_score;
        $log = (float) $this->supervisor_logbook_score;

        return round(($rep * 0.40) + ($cpl * 0.35) + ($log * 0.25), 2);
    }

    /**
     * Hitung Nilai Akhir Komposit Nasional (NA):
     * 60% Mentor Industri + 40% Dosen Pembimbing Kampus.
     */
    public function calculateFinalCompositeScore(): float
    {
        $nm = $this->mentor_score ?? $this->calculateMentorScore();
        $nd = $this->supervisor_score ?? $this->calculateSupervisorScore();

        return round(($nm * 0.60) + ($nd * 0.40), 2);
    }

    /**
     * Konversi Nilai Angka ke Nilai Huruf & Bobot Indeks Prestasi (Standar ITB / Dikti).
     */
    public static function determineGradeLetterAndPoint(float $score): array
    {
        if ($score >= 80.0) {
            return ['letter' => 'A', 'point' => 4.00, 'predicate' => 'Sangat Memuaskan (Pujian)'];
        }
        if ($score >= 73.0) {
            return ['letter' => 'AB', 'point' => 3.50, 'predicate' => 'Sangat Baik'];
        }
        if ($score >= 65.0) {
            return ['letter' => 'B', 'point' => 3.00, 'predicate' => 'Baik'];
        }
        if ($score >= 58.0) {
            return ['letter' => 'BC', 'point' => 2.50, 'predicate' => 'Cukup Baik'];
        }
        if ($score >= 50.0) {
            return ['letter' => 'C', 'point' => 2.00, 'predicate' => 'Cukup'];
        }
        if ($score >= 40.0) {
            return ['letter' => 'D', 'point' => 1.00, 'predicate' => 'Kurang'];
        }

        return ['letter' => 'E', 'point' => 0.00, 'predicate' => 'Gagal'];
    }

    /**
     * Hasilkan segel kriptografis SHA-256 penutupan transkrip MBKM.
     */
    public function generateTranscriptSeal(): string
    {
        $payload = implode('|', [
            $this->id,
            $this->application_log_id,
            $this->official_transcript_number,
            $this->final_score,
            $this->final_grade_letter,
            $this->final_grade_point,
            $this->supervisor_validated_at?->toIso8601String() ?? now()->toIso8601String(),
            config('app.key', 'magangnusa-secure-secret-key-2026'),
        ]);

        return hash('sha256', $payload);
    }
}
