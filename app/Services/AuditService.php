<?php

namespace App\Services;

use App\Models\AuditLog;

class AuditService
{
    public static function log(
        ?int $userId,
        string $action,
        string $entityType,
        ?int $entityId,
        string $description,
        string $ip,
        string $userAgent,
        ?array $oldValues = null,
        ?array $newValues = null
    ): void {
        (new AuditLog())->create([
            'user_id' => $userId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => $description,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'old_values' => $oldValues ? json_encode($oldValues, JSON_UNESCAPED_UNICODE) : null,
            'new_values' => $newValues ? json_encode($newValues, JSON_UNESCAPED_UNICODE) : null,
        ]);
    }
}
