<?php
declare(strict_types=1);

namespace RamLab\Core;

use Throwable;

final class Audit
{
    public static function log(string $action, string $entity, ?int $entityId, ?array $before = null, ?array $after = null): void
    {
        try {
            App::db()->insert('audit_logs', [
                'user_id'     => Auth::id(),
                'action'      => $action,
                'entity'      => $entity,
                'entity_id'   => $entityId,
                'before_json' => $before === null ? null : json_encode($before, JSON_UNESCAPED_UNICODE),
                'after_json'  => $after === null ? null : json_encode($after, JSON_UNESCAPED_UNICODE),
                'ip'          => substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
                'user_agent'  => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
                'created_at'  => App::db()->now(),
            ]);
        } catch (Throwable) {
            // La auditoría nunca debe interrumpir la operación principal.
        }
    }
}
