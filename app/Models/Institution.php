<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Institution extends Model
{
    use HasFactory;

    public const STATUS_VERIFIED = 'terverifikasi';
    public const STATUS_UNKNOWN = 'belum_diketahui';
    public const STATUS_EXPIRED = 'kedaluwarsa';

    protected $fillable = [
        'name',
        'code',
        'type',
        'partnership_status',
        'address',
        'website',
        'contact_email',
        'is_simulation',
    ];

    protected function casts(): array
    {
        return [
            'is_simulation' => 'boolean',
        ];
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }
}
