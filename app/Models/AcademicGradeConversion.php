<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicGradeConversion extends Model
{
    use HasFactory;

    protected $fillable = [
        'internship_final_evaluation_id',
        'application_log_id',
        'course_code',
        'course_name',
        'sks',
        'numerical_score',
        'grade_letter',
        'grade_point',
        'cpl_description',
        'hash_sha256',
    ];

    protected function casts(): array
    {
        return [
            'sks' => 'integer',
            'numerical_score' => 'float',
            'grade_point' => 'float',
        ];
    }

    public function finalEvaluation(): BelongsTo
    {
        return $this->belongsTo(InternshipFinalEvaluation::class, 'internship_final_evaluation_id');
    }

    public function applicationLog(): BelongsTo
    {
        return $this->belongsTo(ApplicationLog::class, 'application_log_id');
    }

    /**
     * Hitung total mutu (SKS x Bobot Nilai).
     */
    public function getQualityPointsAttribute(): float
    {
        return round($this->sks * $this->grade_point, 2);
    }

    /**
     * Hasilkan segel integritas matakuliah.
     */
    public function computeCourseSeal(): string
    {
        $payload = implode(':', [
            $this->id ?? 0,
            $this->course_code,
            $this->sks,
            $this->grade_letter,
            $this->grade_point,
            config('app.key', 'magangnusa-secure-secret-key-2026'),
        ]);

        return hash('sha256', $payload);
    }
}
