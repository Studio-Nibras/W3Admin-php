<?php

declare(strict_types=1);

final class ActivityController
{
    public static function index(): void
    {
        requireAuth();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = min(100, max(1, (int) ($_GET['limit'] ?? 10)));
        $action = strtoupper(trim((string) ($_GET['action'] ?? '')));
        $allowed = ['CREATE','UPDATE','DELETE','LOGIN','LOGOUT','ACCOUNT_UPDATE'];
        if ($action !== '' && !in_array($action, $allowed, true)) {
            $action = '';
        }

        $params = [];
        $where = '';
        if ($action !== '') {
            $where = 'WHERE action = ?';
            $params[] = $action;
        }
        $pdo = db();
        $count = $pdo->prepare('SELECT COUNT(*) FROM activity_logs ' . $where);
        $count->execute($params);
        $total = (int) $count->fetchColumn();
        $offset = ($page - 1) * $limit;
        $stmt = $pdo->prepare(
            'SELECT id, actor_id AS actorId, actor_name AS actorName, action,
                    entity_type AS entityType, entity_id AS entityId, description,
                    metadata, created_at AS createdAt
             FROM activity_logs ' . $where .
            ' ORDER BY created_at DESC, id DESC LIMIT ' . $limit . ' OFFSET ' . $offset
        );
        $stmt->execute($params);
        $logs = $stmt->fetchAll();
        foreach ($logs as &$log) {
            $log['metadata'] = $log['metadata'] ? json_decode((string) $log['metadata'], true) : null;
        }
        unset($log);
        $pagination = [
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => (int) ceil($total / $limit),
        ];
        require __DIR__ . '/../../resources/views/pages/activity-logs.php';
    }
}
