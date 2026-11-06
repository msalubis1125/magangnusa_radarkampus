<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory;

    public const STATUS_VERIFIED = 'terverifikasi';
    public const STATUS_UNKNOWN = 'belum_diketahui';
    public const STATUS_EXPIRED = 'kedaluwarsa';

    protected $fillable = [
        'name',
        'industry',
        'description',
        'partnership_status',
        'website',
        'latitude',
        'longitude',
        'city',
        'address',
        'default_work_mode',
        'work_hours_per_week',
        'selection_method',
        'contact_person',
        'contact_email',
        'contact_phone',
        'is_simulation',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'work_hours_per_week' => 'integer',
            'is_simulation' => 'boolean',
        ];
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    public function opportunities(): HasMany
    {
        return $this->hasMany(Opportunity::class);
    }
}
