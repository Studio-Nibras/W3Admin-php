<?php

declare(strict_types=1);

final class ActivityLogger
{
    public static function log(
        ?int $actorId,
        ?string $actorName,
        string $action,
        string $entityType,
        ?string $entityId,
        string $description,
        ?array $metadata = null,
        ?PDO $connection = null
    ): void {
        $pdo = $connection ?? db();
        $allowed = ['CREATE', 'UPDATE', 'DELETE', 'LOGIN', 'LOGOUT', 'ACCOUNT_UPDATE'];
        if (!in_array($action, $allowed, true)) {
            throw new InvalidArgumentException('Invalid activity action');
        }

        $stmt = $pdo->prepare(
            'INSERT INTO activity_logs
                (actor_id, actor_name, action, entity_type, entity_id, description, metadata)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $actorId,
            $actorName,
            $action,
            $entityType,
            $entityId,
            $description,
            $metadata === null ? null : json_encode($metadata, JSON_UNESCAPED_SLASHES),
        ]);
    }
}
