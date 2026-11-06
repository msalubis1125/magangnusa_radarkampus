<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'institution_id',
        'name',
        'code',
        'degree_level',
        'faculty',
        'is_active',
        'is_simulation',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_simulation' => 'boolean',
        ];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function studentProfiles(): HasMany
    {
        return $this->hasMany(StudentProfile::class);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    public function opportunities(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Opportunity::class, 'opportunity_programs')
            ->withPivot([
                'verification_status',
                'verified_by_user_id',
                'verification_notes',
                'verified_at',
                'academic_credits',
            ])
            ->withTimestamps();
    }
}
