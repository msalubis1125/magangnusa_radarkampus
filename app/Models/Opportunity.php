<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opportunity extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'aktif';
    public const STATUS_CLOSED = 'ditutup';
    public const STATUS_UNVERIFIED = 'belum_diverifikasi';
    public const STATUS_EXPIRED = 'kedaluwarsa';

    public const WORK_MODE_WFO = 'wfo';
    public const WORK_MODE_WFH = 'wfh';
    public const WORK_MODE_HYBRID = 'hybrid';

    protected $fillable = [
        'company_id',
        'title',
        'slug',
        'description',
        'work_mode',
        'location',
        'latitude',
        'longitude',
        'quota',
        'is_all_majors',
        'official_application_url',
        'status',
        'application_deadline',
        'source_note',
        'contact_email',
        'is_simulation',
    ];

    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'is_all_majors' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
            'application_deadline' => 'date',
            'is_simulation' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class, 'opportunity_programs')
            ->withPivot([
                'verification_status',
                'verified_by_user_id',
                'verification_notes',
                'verified_at',
                'academic_credits',
            ])
            ->withTimestamps();
    }

    public function employerRequirements(): HasMany
    {
        return $this->hasMany(EmployerRequirement::class);
    }

    public function savedByUsers(): HasMany
    {
        return $this->hasMany(SavedOpportunity::class);
    }

    public function applicationLogs(): HasMany
    {
        return $this->hasMany(ApplicationLog::class);
    }

    /**
     * Scope: Hanya lowongan aktif dan belum melewati batas waktu pendaftaran (deadline)
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE)
            ->where(function ($sub) {
                $sub->whereNull('application_deadline')
                    ->orWhere('application_deadline', '>=', now()->startOfDay());
            });
    }

    /**
     * Pengecekan apakah batas pendaftaran lowongan telah kadaluarsa.
     */
    public function isExpired(): bool
    {
        return $this->application_deadline && $this->application_deadline->endOfDay()->isPast();
    }

    /**
     * Scope: Pencarian judul atau nama perusahaan
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%")
              ->orWhere('location', 'like', "%{$term}%")
              ->orWhereHas('company', function ($companyQuery) use ($term) {
                  $companyQuery->where('name', 'like', "%{$term}%");
              });
        });
    }

    /**
     * Scope: Filter berdasarkan mode kerja
     */
    public function scopeWorkMode(Builder $query, ?string $mode): Builder
    {
        if (empty($mode) || $mode === 'all') {
            return $query;
        }

        return $query->where('work_mode', $mode);
    }

    /**
     * Scope: Filter berdasarkan program studi / jurusan (termasuk lowongan terbuka semua jurusan)
     */
    public function scopeForProgram(Builder $query, ?int $programId): Builder
    {
        if (empty($programId)) {
            return $query;
        }

        return $query->where(function ($q) use ($programId) {
            $q->where('is_all_majors', true)
              ->orWhereHas('programs', function ($progQ) use ($programId) {
                  $progQ->where('programs.id', $programId);
              });
        });
    }

    /**
     * Label mode kerja ramah pengguna
     */
    public function getWorkModeLabelAttribute(): string
    {
        return match ($this->work_mode) {
            self::WORK_MODE_WFO => 'WFO (Kantor)',
            self::WORK_MODE_WFH => 'WFH (Remote)',
            self::WORK_MODE_HYBRID => 'Hybrid (Kantor & Remote)',
            default => strtoupper($this->work_mode),
        };
    }

    /**
     * Label status peluang ramah pengguna
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => 'Aktif',
            self::STATUS_CLOSED => 'Ditutup',
            self::STATUS_UNVERIFIED => 'Belum Diverifikasi',
            self::STATUS_EXPIRED => 'Kedaluwarsa',
            default => ucfirst($this->status),
        };
    }

    /**
     * Cek apakah tenggat lamaran sudah lewat
     */
    public function getIsDeadlinePassedAttribute(): bool
    {
        return $this->application_deadline->endOfDay()->isPast();
    }
}
