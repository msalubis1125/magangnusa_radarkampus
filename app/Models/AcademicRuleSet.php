<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicRuleSet extends Model
{
    use HasFactory;

    public const STATUS_APPROVED = 'disahkan';
    public const STATUS_DRAFT = 'draf';
    public const STATUS_EXPIRED = 'kedaluwarsa';

    protected $fillable = [
        'program_id',
        'version',
        'status',
        'effective_date',
        'approved_by_user_id',
        'notes',
        'is_simulation',
    ];

    protected function casts(): array
    {
        return [
            'effective_date' => 'date',
            'is_simulation' => 'boolean',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    public function rules(): HasMany
    {
        return $this->hasMany(AcademicRule::class);
    }
}
