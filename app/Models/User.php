<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_MAHASISWA = 'mahasiswa';
    public const ROLE_ADMIN_PRODI = 'admin_prodi';
    public const ROLE_DOSEN = 'dosen_pembimbing';
    public const ROLE_PERUSAHAAN = 'perusahaan';
    public const ROLE_ADMIN_SISTEM = 'admin_sistem';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'phone',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Keanggotaan dan cakupan hak akses.
     */
    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    /**
     * Keanggotaan aktif utama.
     */
    public function activeMembership(): HasOne
    {
        return $this->hasOne(Membership::class)->where('status', 'active');
    }

    /**
     * Profil mahasiswa jika user adalah mahasiswa.
     */
    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    /**
     * Peluang yang disimpan oleh mahasiswa.
     */
    public function savedOpportunities(): HasMany
    {
        return $this->hasMany(SavedOpportunity::class);
    }

    /**
     * Log pelacakan lamaran mandiri mahasiswa.
     */
    public function applicationLogs(): HasMany
    {
        return $this->hasMany(ApplicationLog::class);
    }

    /**
     * Pengecekan peran pengguna.
     */
    public function hasRole(string|array $roles): bool
    {
        if (is_string($roles)) {
            return $this->role === $roles;
        }

        return in_array($this->role, $roles, true);
    }

    public function isMahasiswa(): bool
    {
        return $this->role === self::ROLE_MAHASISWA;
    }

    public function isAdminProdi(): bool
    {
        return $this->role === self::ROLE_ADMIN_PRODI;
    }

    public function isDosen(): bool
    {
        return $this->role === self::ROLE_DOSEN;
    }

    public function isPerusahaan(): bool
    {
        return $this->role === self::ROLE_PERUSAHAAN;
    }

    public function isAdminSistem(): bool
    {
        return $this->role === self::ROLE_ADMIN_SISTEM;
    }

    /**
     * URL dashboard sesuai peran.
     */
    public function getDashboardUrl(): string
    {
        return match ($this->role) {
            self::ROLE_MAHASISWA => route('mahasiswa.dashboard'),
            self::ROLE_ADMIN_PRODI => route('admin-prodi.dashboard'),
            self::ROLE_PERUSAHAAN => route('perusahaan.dashboard'),
            self::ROLE_ADMIN_SISTEM => route('admin-sistem.dashboard'),
            self::ROLE_DOSEN => route('dosen.logbook', 'itb-letter-sample-token-2026'),
            default => route('home'),
        };
    }

    /**
     * Label peran yang ramah dibaca manusia (adaptif multi-kampus).
     */
    public function getRoleLabelAttribute(): string
    {
        $instCode = strtoupper(
            $this->studentProfile?->program?->institution?->code
            ?? $this->activeMembership?->institution?->code
            ?? ''
        );

        $campusSuffix = match ($instCode) {
            'ITB' => ' ITB',
            'UIN-SUSKA' => ' UIN Suska Riau',
            '' => '',
            default => ' ' . $instCode,
        };

        return match ($this->role) {
            self::ROLE_MAHASISWA => 'Mahasiswa' . $campusSuffix,
            self::ROLE_ADMIN_PRODI => 'Admin Program Studi' . $campusSuffix,
            self::ROLE_DOSEN => 'Dosen Pembimbing' . $campusSuffix,
            self::ROLE_PERUSAHAAN => 'Perusahaan / Mitra Industri',
            self::ROLE_ADMIN_SISTEM => 'Admin Sistem',
            default => ucfirst(str_replace('_', ' ', $this->role)),
        };
    }
}
