<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternshipLogbook extends Model
{
    use HasFactory;

    public const MENTOR_STATUS_PENDING = 'pending';
    public const MENTOR_STATUS_APPROVED = 'approved';
    public const MENTOR_STATUS_REVISION = 'revision_requested';

    public const SUPERVISOR_STATUS_PENDING = 'pending';
    public const SUPERVISOR_STATUS_VALIDATED = 'validated';
    public const SUPERVISOR_STATUS_FLAGGED = 'flagged';

    protected $fillable = [
        'application_log_id',
        'week_number',
        'activity_date',
        'hours_spent',
        'phase_milestone',
        'activity_title',
        'activity_description',
        'artifact_url',
        'competency_tags',
        'mentor_status',
        'mentor_rating',
        'mentor_feedback',
        'mentor_approved_at',
        'supervisor_status',
        'supervisor_feedback',
        'supervisor_validated_at',
        'hash_sha256',
    ];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'hours_spent' => 'integer',
            'competency_tags' => 'array',
            'mentor_rating' => 'integer',
            'mentor_approved_at' => 'datetime',
            'supervisor_validated_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke berkas lamaran induk.
     */
    public function applicationLog(): BelongsTo
    {
        return $this->belongsTo(ApplicationLog::class, 'application_log_id');
    }

    /**
     * Hasilkan segel kriptografis SHA-256 yang mengikat seluruh verifikasi 3-pihak.
     */
    public function computeSha256Seal(): string
    {
        $payload = implode('|', [
            $this->id ?? 0,
            $this->application_log_id,
            $this->week_number,
            $this->hours_spent,
            $this->mentor_status,
            $this->mentor_rating ?? 0,
            $this->supervisor_status,
            config('app.key', 'magangnusa-secure-secret-key-2026'),
        ]);

        return hash('sha256', $payload);
    }

    /**
     * Status label pembacaan ramah manusia untuk mentor.
     */
    public function getMentorStatusLabelAttribute(): string
    {
        return match ($this->mentor_status) {
            self::MENTOR_STATUS_APPROVED => 'Disetujui Mentor Industri',
            self::MENTOR_STATUS_REVISION => 'Perlu Revisi Mahasiswa',
            default => 'Menunggu Review Mentor',
        };
    }

    /**
     * Status label pembacaan ramah manusia untuk dosen (adaptif multi-kampus).
     */
    public function getSupervisorStatusLabelAttribute(): string
    {
        $instCode = strtoupper(
            $this->applicationLog?->user?->studentProfile?->program?->institution?->code ?? 'ITB'
        );

        $campusLabel = match ($instCode) {
            'ITB' => 'Dosen ITB',
            'UIN-SUSKA' => 'Dosen UIN Suska',
            default => 'Dosen Pembimbing',
        };

        return match ($this->supervisor_status) {
            self::SUPERVISOR_STATUS_VALIDATED => "Tervalidasi CPL {$campusLabel}",
            self::SUPERVISOR_STATUS_FLAGGED => 'Perlu Perhatian Khusus',
            default => 'Menunggu Validasi Dosen',
        };
    }
}
