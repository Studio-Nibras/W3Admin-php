<?php

declare(strict_types=1);

final class CrudModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = db();
    }

    public function list(
        string $table,
        string $alias,
        array $columns,
        string $searchColumn,
        array $searchColumns,
        string $orderColumn,
        int $page,
        int $limit,
        ?string $search = null,
        array $extraParams = []
    ): array {
        $where = [];
        $params = [];

        if ($search !== null && $search !== '') {
            $terms = [];
            foreach ($searchColumns as $column) {
                $terms[] = '`' . $column . '` LIKE ?';
                $params[] = '%' . $search . '%';
            }
            $where[] = '(' . implode(' OR ', $terms) . ')';
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $count = $this->pdo->prepare("SELECT COUNT(*) AS total FROM `{$table}` {$whereSql}");
        $count->execute($params);
        $total = (int) $count->fetchColumn();
        $totalPages = (int) ceil($total / $limit);
        $offset = ($page - 1) * $limit;

        $selectColumns = implode(', ', array_map(
            static fn(string $column): string => '`' . $column . '`',
            $columns
        ));
        $stmt = $this->pdo->prepare(
            "SELECT {$selectColumns} FROM `{$table}` {$whereSql}
             ORDER BY `{$orderColumn}` ASC LIMIT {$limit} OFFSET {$offset}"
        );
        $stmt->execute($params);

        return [
            'data' => $stmt->fetchAll(),
            'pagination' => [
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'totalPages' => $totalPages,
            ],
        ];
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }
}
