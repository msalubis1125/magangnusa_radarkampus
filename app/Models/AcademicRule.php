<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicRule extends Model
{
    use HasFactory;

    public const TYPE_SKS_MIN = 'sks_minimum';
    public const TYPE_SEMESTER_MIN = 'semester_minimum';
    public const TYPE_GPA_MIN = 'gpa_minimum';
    public const TYPE_ACADEMIC_STATUS = 'academic_status';

    protected $fillable = [
        'academic_rule_set_id',
        'rule_type',
        'label',
        'operator',
        'expected_value',
        'is_mandatory',
        'source_reference',
    ];

    protected function casts(): array
    {
        return [
            'is_mandatory' => 'boolean',
        ];
    }

    public function ruleSet(): BelongsTo
    {
        return $this->belongsTo(AcademicRuleSet::class, 'academic_rule_set_id');
    }
}
