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
        'logo_path',
        'brand_color',
        'official_seal_text',
        'rector_sk_reference',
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

    /**
     * Nama bersih institusi (tanpa label data simulasi)
     */
    public function getCleanNameAttribute(): string
    {
        return trim(str_replace('[DATA SIMULASI]', '', $this->name));
    }

    /**
     * Logo URL institusi atau fallback
     */
    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo_path) {
            return asset($this->logo_path);
        }

        return null;
    }

    /**
     * Inisial atau Akronim Resmi
     */
    public function getInitialsAttribute(): string
    {
        if ($this->code) {
            return strtoupper($this->code);
        }

        $words = explode(' ', $this->clean_name);
        $acronym = '';
        foreach ($words as $w) {
            if (!empty($w)) {
                $acronym .= strtoupper(substr($w, 0, 1));
            }
        }

        return substr($acronym, 0, 4) ?: 'UNIV';
    }
}
