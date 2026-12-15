<?php

namespace App\Services;

use App\Models\AdminLog;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class AdminLogService
{
    private const HIDDEN_ATTRIBUTES = [
        'password',
        'remember_token',
        'created_at',
        'updated_at',
    ];

    public static function record(
        string $action,
        ?string $targetType,
        mixed $targetId,
        string $description,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?User $actor = null
    ): ?AdminLog {
        $user = $actor ?? Auth::user();

        if (! $user || ($user->role ?? null) !== 'Admin') {
            return null;
        }

        return AdminLog::create([
            'user_id' => (string) $user->getKey(),
            'user_name' => $user->name ?? $user->username ?? 'Admin',
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId !== null ? (string) $targetId : null,
            'description' => mb_substr($description, 0, 255),
            'old_values' => self::sanitize($oldValues),
            'new_values' => self::sanitize($newValues),
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
        ]);
    }

    private static function sanitize(?array $values): ?array
    {
        if (empty($values)) {
            return null;
        }

        $filtered = Arr::except($values, self::HIDDEN_ATTRIBUTES);

        return empty($filtered) ? null : $filtered;
    }
}