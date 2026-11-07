<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    /**
     * Catat aktivitas penting ke audit trail dengan segel kriptografis SHA-256 (Tamper-Evident Ledger).
     */
    public static function log(
        string $action,
        Model $model,
        string $description,
        ?array $details = null,
        ?User $user = null
    ): AuditLog {
        $currentUser = $user ?? Auth::user();
        $ip = request()->ip();
        $now = now()->toIso8601String();

        // Pembangkitan segel kriptografis SHA-256 (Mengunci: waktu, aktor, aksi, target, payload, ip)
        $payloadToHash = implode('|', [
            $now,
            $currentUser?->id ?? 'system',
            $action,
            get_class($model),
            $model->getKey(),
            $ip ?? '127.0.0.1',
            json_encode($details ?? []),
        ]);
        $hashSha256 = hash('sha256', $payloadToHash);

        return AuditLog::create([
            'user_id' => $currentUser?->id,
            'action' => $action,
            'auditable_type' => get_class($model),
            'auditable_id' => $model->getKey(),
            'description' => $description,
            'details' => $details,
            'ip_address' => $ip,
            'hash_sha256' => $hashSha256,
        ]);
    }
}
