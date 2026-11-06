<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'program_id',
        'nim',
        'semester',
        'sks_completed',
        'gpa',
        'academic_status',
        'cv_url',
        'linkedin_url',
        'portfolio_url',
        'domicile_city',
        'career_interest',
        'notes',
        'is_simulation',
    ];

    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'sks_completed' => 'integer',
            'gpa' => 'float',
            'is_simulation' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
