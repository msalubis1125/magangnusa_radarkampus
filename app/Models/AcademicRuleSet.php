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

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'Disahkan & Aktif',
            self::STATUS_DRAFT => 'Draf AI (Menunggu Persetujuan)',
            self::STATUS_EXPIRED => 'Kedaluwarsa / Arsip',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'bg-emerald-50 text-emerald-700 border-emerald-300',
            self::STATUS_DRAFT => 'bg-amber-50 text-amber-700 border-amber-300',
            self::STATUS_EXPIRED => 'bg-slate-100 text-slate-600 border-slate-300',
            default => 'bg-slate-100 text-slate-700 border-slate-300',
        };
    }
}
