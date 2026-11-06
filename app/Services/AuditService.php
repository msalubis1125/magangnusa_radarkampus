<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    /**
     * Catat aktivitas penting ke audit trail.
     */
    public static function log(
        string $action,
        Model $model,
        string $description,
        ?array $details = null,
        ?User $user = null
    ): AuditLog {
        $currentUser = $user ?? Auth::user();

        return AuditLog::create([
            'user_id' => $currentUser?->id,
            'action' => $action,
            'auditable_type' => get_class($model),
            'auditable_id' => $model->getKey(),
            'description' => $description,
            'details' => $details,
            'ip_address' => request()->ip(),
        ]);
    }
}
