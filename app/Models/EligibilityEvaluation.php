<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EligibilityEvaluation extends Model
{
    use HasFactory;

    public const RESULT_ELIGIBLE = 'eligible_on_record';
    public const RESULT_NOT_ELIGIBLE = 'not_eligible_on_record';
    public const RESULT_NEEDS_CONFIRMATION = 'needs_confirmation';

    protected $fillable = [
        'user_id',
        'opportunity_id',
        'academic_rule_set_id',
        'rule_version',
        'overall_result',
        'overall_summary',
        'profile_snapshot',
        'evaluated_at',
    ];

    protected function casts(): array
    {
        return [
            'profile_snapshot' => 'array',
            'evaluated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(Opportunity::class);
    }

    public function ruleSet(): BelongsTo
    {
        return $this->belongsTo(AcademicRuleSet::class, 'academic_rule_set_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(EligibilityEvaluationItem::class);
    }

    public function getResultLabelAttribute(): string
    {
        return match ($this->overall_result) {
            self::RESULT_ELIGIBLE => 'Memenuhi Aturan Tercatat',
            self::RESULT_NOT_ELIGIBLE => 'Tidak Memenuhi Aturan Tercatat',
            self::RESULT_NEEDS_CONFIRMATION => 'Perlu Konfirmasi',
            default => ucfirst(str_replace('_', ' ', $this->overall_result)),
        };
    }

    public function getResultBadgeClassAttribute(): string
    {
        return match ($this->overall_result) {
            self::RESULT_ELIGIBLE => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            self::RESULT_NOT_ELIGIBLE => 'bg-rose-100 text-rose-800 border-rose-300',
            self::RESULT_NEEDS_CONFIRMATION => 'bg-amber-100 text-amber-900 border-amber-300',
            default => 'bg-slate-100 text-slate-800 border-slate-300',
        };
    }
}
