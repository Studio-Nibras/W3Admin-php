<?php

declare(strict_types=1);

final class DashboardController
{
    public static function index(): void
    {
        requireAuth();
        $pdo = db();
        $summary = [
            'totalProducts' => (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(),
            'totalCustomers' => (int) $pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn(),
            'totalOrders' => (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
            'totalSales' => (float) $pdo->query(
                'SELECT COALESCE(SUM(od.Quantity * p.Price), 0)
                 FROM order_details od INNER JOIN products p ON p.ProductID = od.ProductID'
            )->fetchColumn(),
        ];

        $recentOrders = $pdo->query(
            'SELECT o.OrderID AS id, o.OrderDate AS orderDate, c.CustomerName AS customerName,
                    COUNT(od.OrderDetailID) AS itemCount,
                    COALESCE(SUM(od.Quantity * p.Price), 0) AS total
             FROM orders o
             LEFT JOIN customers c ON c.CustomerID = o.CustomerID
             LEFT JOIN order_details od ON od.OrderID = o.OrderID
             LEFT JOIN products p ON p.ProductID = od.ProductID
             GROUP BY o.OrderID, o.OrderDate, c.CustomerName
             ORDER BY o.OrderDate DESC, o.OrderID DESC LIMIT 5'
        )->fetchAll();

        $salesRows = $pdo->query(
            "SELECT DATE_FORMAT(o.OrderDate, '%Y-%m') AS period,
                    SUM(od.Quantity * p.Price) AS sales
             FROM orders o
             INNER JOIN order_details od ON od.OrderID = o.OrderID
             INNER JOIN products p ON p.ProductID = od.ProductID
             WHERE o.OrderDate IS NOT NULL
             GROUP BY DATE_FORMAT(o.OrderDate, '%Y-%m')
             ORDER BY period DESC LIMIT 6"
        )->fetchAll();
        usort($salesRows, static fn($a, $b) => strcmp((string) $a['period'], (string) $b['period']));
        $salesRows = array_map(static fn($row) => [
            'period' => $row['period'],
            'sales' => round((float) $row['sales'], 2),
        ], $salesRows);

        require __DIR__ . '/../../resources/views/pages/dashboard.php';
    }
}
