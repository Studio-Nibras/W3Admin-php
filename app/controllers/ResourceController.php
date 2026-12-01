<?php

declare(strict_types=1);

final class ResourceController
{
    private static array $config = [
        'products' => [
            'table' => 'products', 'id' => 'ProductID', 'name' => 'ProductName',
            'entity' => 'PRODUCT', 'order' => 'ProductID',
            'search' => ['ProductName'],
            'columns' => ['ProductID','ProductName','SupplierID','CategoryID','Unit','Price'],
            'aliases' => ['id','name','supplierId','categoryId','unit','price'],
        ],
        'categories' => [
            'table' => 'categories', 'id' => 'CategoryID', 'name' => 'CategoryName',
            'entity' => 'CATEGORY', 'order' => 'CategoryName',
            'search' => ['CategoryName','Description'],
            'columns' => ['CategoryID','CategoryName','Description'],
            'aliases' => ['id','name','description'],
        ],
        'customers' => [
            'table' => 'customers', 'id' => 'CustomerID', 'name' => 'CustomerName',
            'entity' => 'CUSTOMER', 'order' => 'CustomerID',
            'search' => ['CustomerName','ContactName','Address','City','PostalCode','Country'],
            'columns' => ['CustomerID','CustomerName','ContactName','Address','City','PostalCode','Country'],
            'aliases' => ['id','name','contactName','address','city','postalCode','country'],
        ],
        'suppliers' => [
            'table' => 'suppliers', 'id' => 'SupplierID', 'name' => 'SupplierName',
            'entity' => 'SUPPLIER', 'order' => 'SupplierName',
            'search' => ['SupplierName','ContactName','Address','City','PostalCode','Country','Phone'],
            'columns' => ['SupplierID','SupplierName','ContactName','Address','City','PostalCode','Country','Phone'],
            'aliases' => ['id','name','contactName','address','city','postalCode','country','phone'],
        ],
    ];

    public static function index(string $resource): void
    {
        requireAuth();
        $config = self::$config[$resource];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = min(100, max(1, (int) ($_GET['limit'] ?? 10)));
        $search = trim((string) ($_GET['search'] ?? ''));

        $model = new CrudModel();
        $result = $model->list(
            $config['table'], $resource, $config['columns'], $config['name'],
            $config['search'], $config['order'], $page, $limit,
            $search !== '' ? $search : null
        );
        $mapped = [];
        foreach ($result['data'] as $row) {
            $item = [];
            foreach ($config['aliases'] as $index => $alias) {
                $item[$alias] = $row[$config['columns'][$index]];
            }
            $mapped[] = $item;
        }

        $pdo = db();
        $categories = $resource === 'products'
            ? $pdo->query('SELECT CategoryID AS id, CategoryName AS name FROM categories ORDER BY CategoryName')->fetchAll()
            : [];
        $suppliers = $resource === 'products'
            ? $pdo->query('SELECT SupplierID AS id, SupplierName AS name FROM suppliers ORDER BY SupplierName')->fetchAll()
            : [];

        $items = $mapped;
        $pagination = $result['pagination'];
        $flashSuccess = flash('success');
        $flashError = flash('error');
        require __DIR__ . '/../../resources/views/pages/resource.php';
    }

    public static function store(string $resource): void
    {
        requireAuth();
        requireCsrf();
        $config = self::$config[$resource];
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $data = self::validate($resource);
            if (is_string($data)) {
                throw new InvalidArgumentException($data);
            }
            $columns = array_keys($data);
            $placeholders = implode(', ', array_fill(0, count($columns), '?'));
            $stmt = $pdo->prepare(
                'INSERT INTO `' . $config['table'] . '` (`' .
                implode('`, `', $columns) . '`) VALUES (' . $placeholders . ')'
            );
            $stmt->execute(array_values($data));
            $id = (int) $pdo->lastInsertId();
            $name = self::displayName($resource, $data);
            ActivityLogger::log((int) $_SESSION['admin']['id'], $_SESSION['admin']['name'],
                'CREATE', $config['entity'], (string) $id,
                'Created ' . rtrim(strtolower($config['entity']), 's') . ': ' . $name,
                null, $pdo);
            $pdo->commit();
            flash('success', ucfirst(rtrim($resource, 's')) . ' created successfully.');
        } catch (InvalidArgumentException $error) {
            $pdo->rollBack();
            flash('error', $error->getMessage());
        } catch (PDOException $error) {
            $pdo->rollBack();
            error_log('Create ' . $resource . ' failed: ' . $error->getMessage());
            flash('error', 'Failed to create ' . rtrim($resource, 's'));
        }
        redirect('/' . $resource);
    }

    public static function update(string $resource, int $id): void
    {
        requireAuth();
        requireCsrf();
        $config = self::$config[$resource];
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $data = self::validate($resource);
            if (is_string($data)) {
                throw new InvalidArgumentException($data);
            }
            $assignments = implode(', ', array_map(
                static fn(string $column): string => '`' . $column . '` = ?',
                array_keys($data)
            ));
            $stmt = $pdo->prepare(
                'UPDATE `' . $config['table'] . '` SET ' . $assignments .
                ' WHERE `' . $config['id'] . '` = ?'
            );
            $stmt->execute([...array_values($data), $id]);
            if ($stmt->rowCount() === 0) {
                throw new InvalidArgumentException(ucfirst(rtrim($resource, 's')) . ' not found');
            }
            $name = self::displayName($resource, $data);
            ActivityLogger::log((int) $_SESSION['admin']['id'], $_SESSION['admin']['name'],
                'UPDATE', $config['entity'], (string) $id,
                'Updated ' . rtrim(strtolower($config['entity']), 's') . ': ' . $name,
                null, $pdo);
            $pdo->commit();
            flash('success', ucfirst(rtrim($resource, 's')) . ' updated successfully.');
        } catch (InvalidArgumentException $error) {
            $pdo->rollBack();
            flash('error', $error->getMessage());
        } catch (PDOException $error) {
            $pdo->rollBack();
            error_log('Update ' . $resource . ' failed: ' . $error->getMessage());
            flash('error', 'Failed to update ' . rtrim($resource, 's'));
        }
        redirect('/' . $resource);
    }

    public static function delete(string $resource, int $id): void
    {
        requireAuth();
        requireCsrf();
        $config = self::$config[$resource];
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $nameStmt = $pdo->prepare(
                'SELECT `' . $config['name'] . '` FROM `' . $config['table'] .
                '` WHERE `' . $config['id'] . '` = ? LIMIT 1'
            );
            $nameStmt->execute([$id]);
            $name = $nameStmt->fetchColumn();
            if ($name === false) {
                throw new InvalidArgumentException(ucfirst(rtrim($resource, 's')) . ' not found');
            }
            $stmt = $pdo->prepare(
                'DELETE FROM `' . $config['table'] . '` WHERE `' . $config['id'] . '` = ?'
            );
            $stmt->execute([$id]);
            ActivityLogger::log((int) $_SESSION['admin']['id'], $_SESSION['admin']['name'],
                'DELETE', $config['entity'], (string) $id,
                'Deleted ' . rtrim(strtolower($config['entity']), 's') . ': ' . (string) $name,
                null, $pdo);
            $pdo->commit();
            flash('success', ucfirst(rtrim($resource, 's')) . ' deleted successfully.');
        } catch (InvalidArgumentException $error) {
            $pdo->rollBack();
            flash('error', $error->getMessage());
        } catch (PDOException $error) {
            $pdo->rollBack();
            if ((int) $error->getCode() === 23000) {
                flash('error', 'Cannot delete this record because it is used by another record.');
            } else {
                error_log('Delete ' . $resource . ' failed: ' . $error->getMessage());
                flash('error', 'Failed to delete ' . rtrim($resource, 's'));
            }
        }
        redirect('/' . $resource);
    }

    private static function validate(string $resource): array|string
    {
        $text = static fn(string $key): string => trim((string) ($_POST[$key] ?? ''));

        if ($resource === 'products') {
            $name = $text('name');
            $unit = $text('unit');
            $supplierId = (int) ($_POST['supplierId'] ?? 0);
            $categoryId = (int) ($_POST['categoryId'] ?? 0);
            $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
            if (!$name || !$unit || $supplierId < 1 || $categoryId < 1 ||
                $price === false || $price < 0) {
                return 'Name, unit, supplier, category, and a valid non-negative price are required';
            }
            return [
                'ProductName' => $name,
                'SupplierID' => $supplierId,
                'CategoryID' => $categoryId,
                'Unit' => $unit,
                'Price' => $price,
            ];
        }
        if ($resource === 'categories') {
            $name = $text('name');
            if (!$name) return 'Category name is required';
            return ['CategoryName' => $name, 'Description' => $text('description')];
        }
        if ($resource === 'customers') {
            $name = $text('name');
            if (!$name) return 'Customer name is required';
            return [
                'CustomerName' => $name,
                'ContactName' => $text('contactName'),
                'Address' => $text('address'),
                'City' => $text('city'),
                'PostalCode' => $text('postalCode'),
                'Country' => $text('country'),
            ];
        }
        $name = $text('name');
        if (!$name) return 'Supplier name is required';
        return [
            'SupplierName' => $name,
            'ContactName' => $text('contactName'),
            'Address' => $text('address'),
            'City' => $text('city'),
            'PostalCode' => $text('postalCode'),
            'Country' => $text('country'),
            'Phone' => $text('phone'),
        ];
    }

    private static function displayName(string $resource, array $data): string
    {
        $key = match ($resource) {
            'products' => 'ProductName',
            'categories' => 'CategoryName',
            'customers' => 'CustomerName',
            default => 'SupplierName',
        };
        return (string) ($data[$key] ?? 'Record');
    }
}
