<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ApplicationLog extends Model
{
    use HasFactory;

    public const STATUS_BELUM_MELAMAR = 'belum_melamar';
    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_DICATAT = 'dicatat_mahasiswa';
    public const STATUS_REVIEW = 'dalam_review';
    public const STATUS_WAWANCARA = 'wawancara';
    public const STATUS_DITERIMA = 'diterima';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_APPROVED_DOSEN = 'disetujui_dosen';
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
        'partner_notes',
        'interview_scheduled_at',
        'supervisor_id',
        'supervisor_approved_at',
        'supervisor_notes',
        'verification_token',
        'official_letter_number',
        'digital_seal_sha256',
        'schedule_ai_summary',
        'schedule_milestones',
    ];

    protected function casts(): array
    {
        return [
            'applied_at' => 'date',
            'interview_scheduled_at' => 'datetime',
            'supervisor_approved_at' => 'datetime',
            'schedule_milestones' => 'array',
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

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    /**
     * Seluruh entri logbook dan jam kerja mingguan magang.
     */
    public function logbooks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(InternshipLogbook::class, 'application_log_id')->orderBy('week_number', 'asc');
    }

    /**
     * Evaluasi akhir komposit 360 derajat (Gate 05 Closing the Loop).
     */
    public function finalEvaluation(): HasOne
    {
        return $this->hasOne(InternshipFinalEvaluation::class, 'application_log_id');
    }

    /**
     * Ekuivalensi transkrip resmi 20 SKS MBKM.
     */
    public function gradeConversions(): HasMany
    {
        return $this->hasMany(AcademicGradeConversion::class, 'application_log_id');
    }

    /**
     * Total jam riil yang telah tercatat oleh mahasiswa.
     */
    public function getTotalHoursLoggedAttribute(): int
    {
        return (int) $this->logbooks->sum('hours_spent');
    }

    /**
     * Total jam riil yang telah disetujui oleh mentor industri.
     */
    public function getApprovedHoursAttribute(): int
    {
        return (int) $this->logbooks->where('mentor_status', InternshipLogbook::MENTOR_STATUS_APPROVED)->sum('hours_spent');
    }

    /**
     * Total jam riil yang telah divalidasi oleh dosen pembimbing kampus.
     */
    public function getValidatedHoursAttribute(): int
    {
        return (int) $this->logbooks->where('supervisor_status', InternshipLogbook::SUPERVISOR_STATUS_VALIDATED)->sum('hours_spent');
    }

    /**
     * Persentase pemenuhan beban 960 jam (ekuivalensi 20 SKS).
     */
    public function getProgressPercentageAttribute(): float
    {
        $approved = $this->approved_hours;
        if ($approved <= 0) {
            return 0.0;
        }

        return min(100.0, round(($approved / 960) * 100, 1));
    }

    /**
     * Menghitung minggu berjalan saat ini (1..24).
     */
    public function getCurrentWeekNumberAttribute(): int
    {
        $maxRecordedWeek = (int) $this->logbooks->max('week_number');
        if ($maxRecordedWeek >= 24) {
            return 24;
        }

        return max(1, $maxRecordedWeek + 1);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_BELUM_MELAMAR => 'Belum Melamar',
            self::STATUS_DIAJUKAN => 'Lamaran Terkirim (Menunggu Review)',
            self::STATUS_DICATAT => 'Dicatat Mahasiswa',
            self::STATUS_REVIEW => 'Sedang Direview HR Mitra',
            self::STATUS_WAWANCARA => 'Tahap Wawancara / Seleksi',
            self::STATUS_DITERIMA => 'Diterima Mitra (Menunggu Persetujuan Dosen)',
            self::STATUS_DITOLAK => 'Belum Lolos Seleksi',
            self::STATUS_APPROVED_DOSEN => 'Disahkan Resmi Dosen ITB (Surat Terbit)',
            self::STATUS_PROSES => 'Sedang Diproses Mitra',
            self::STATUS_SELESAI => 'Selesai Magang',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_BELUM_MELAMAR => 'bg-slate-100 text-slate-700 border-slate-300',
            self::STATUS_DIAJUKAN => 'bg-blue-50 text-blue-700 border-blue-300 font-semibold',
            self::STATUS_DICATAT => 'bg-slate-100 text-slate-700 border-slate-300',
            self::STATUS_REVIEW => 'bg-indigo-50 text-indigo-700 border-indigo-300 font-semibold',
            self::STATUS_WAWANCARA => 'bg-purple-50 text-purple-700 border-purple-300 font-bold',
            self::STATUS_DITERIMA => 'bg-emerald-100 text-emerald-900 border-emerald-400 font-extrabold',
            self::STATUS_DITOLAK => 'bg-rose-50 text-rose-700 border-rose-300 font-medium',
            self::STATUS_APPROVED_DOSEN => 'bg-emerald-600 text-white border-emerald-700 font-extrabold shadow-2xs',
            self::STATUS_PROSES => 'bg-amber-50 text-amber-700 border-amber-300',
            self::STATUS_SELESAI => 'bg-slate-800 text-white border-slate-900 font-bold',
            default => 'bg-slate-100 text-slate-700 border-slate-300',
        };
    }
}
