<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationLog extends Model
{
    use HasFactory;

    public const STATUS_BELUM_MELAMAR = 'belum_melamar';
    public const STATUS_DICATAT = 'dicatat_mahasiswa';
    public const STATUS_PROSES = 'proses';
    public const STATUS_SELESAI = 'selesai';

    protected $fillable = [
        'user_id',
        'opportunity_id',
        'status',
        'applied_at',
        'application_number',
        'notes',
        'external_application_url',
    ];

    protected function casts(): array
    {
        return [
            'applied_at' => 'date',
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

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_BELUM_MELAMAR => 'Belum Melamar',
            self::STATUS_DICATAT => 'Dicatat Mahasiswa',
            self::STATUS_PROSES => 'Sedang Diproses Mitra',
            self::STATUS_SELESAI => 'Selesai / Terkonfirmasi',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_BELUM_MELAMAR => 'bg-slate-100 text-slate-700 border-slate-300',
            self::STATUS_DICATAT => 'bg-blue-50 text-blue-700 border-blue-300',
            self::STATUS_PROSES => 'bg-amber-50 text-amber-700 border-amber-300',
            self::STATUS_SELESAI => 'bg-emerald-50 text-emerald-700 border-emerald-300',
            default => 'bg-slate-100 text-slate-700 border-slate-300',
        };
    }
}
