<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EligibilityEvaluationItem extends Model
{
    use HasFactory;

    public const RESULT_PASS = 'pass';
    public const RESULT_FAIL = 'fail';
    public const RESULT_UNKNOWN = 'unknown';

    protected $fillable = [
        'eligibility_evaluation_id',
        'academic_rule_id',
        'rule_type',
        'rule_label',
        'operator',
        'expected_value',
        'actual_value',
        'is_mandatory',
        'result',
        'reason',
        'source_reference',
    ];

    protected function casts(): array
    {
        return [
            'is_mandatory' => 'boolean',
        ];
    }

    public function evaluation(): BelongsTo
    {
        return $this->belongsTo(EligibilityEvaluation::class, 'eligibility_evaluation_id');
    }

    public function rule(): BelongsTo
    {
        return $this->belongsTo(AcademicRule::class, 'academic_rule_id');
    }

    public function getResultLabelAttribute(): string
    {
        return match ($this->result) {
            self::RESULT_PASS => 'Lolos (Pass)',
            self::RESULT_FAIL => 'Gagal (Fail)',
            self::RESULT_UNKNOWN => 'Perlu Konfirmasi (Unknown)',
            default => ucfirst($this->result),
        };
    }

    public function getResultBadgeClassAttribute(): string
    {
        return match ($this->result) {
            self::RESULT_PASS => 'bg-emerald-100 text-emerald-800',
            self::RESULT_FAIL => 'bg-rose-100 text-rose-800',
            self::RESULT_UNKNOWN => 'bg-amber-100 text-amber-900',
            default => 'bg-slate-100 text-slate-800',
        };
    }
}
