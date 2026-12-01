<?php

declare(strict_types=1);

final class AuthController
{
    public static function showLogin(): void
    {
        if (isAuthenticated()) {
            redirect('/dashboard');
        }
        $error = flash('error');
        require __DIR__ . '/../../resources/views/auth/login.php';
    }

    public static function setupStatus(): void
    {
        $count = (int) db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
        if ($count === 0) {
            require __DIR__ . '/../../resources/views/auth/setup.php';
            return;
        }
        redirect('/login');
    }

    public static function setupAdmin(): void
    {
        requireCsrf();
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        if (!$name || !$email || !$password) {
            flash('error', 'Name, email, and password are required');
            redirect('/setup');
        }
        if (strlen($name) > 100 || strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please enter valid administrator details');
            redirect('/setup');
        }
        if (strlen($password) < 8 || strlen($password) > 72) {
            flash('error', 'Password must be between 8 and 72 characters');
            redirect('/setup');
        }

        $pdo = db();
        $pdo->beginTransaction();
        try {
            $existing = $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
            if ((int) $existing > 0) {
                $pdo->rollBack();
                flash('error', 'Admin setup has already been completed');
                redirect('/setup');
            }

            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            $stmt = $pdo->prepare('INSERT INTO admins (name, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, $hash]);
            $id = (int) $pdo->lastInsertId();

            ActivityLogger::log($id, $name, 'CREATE', 'admin', (string) $id,
                'Initial admin account created', null, $pdo);
            $pdo->commit();
        } catch (Throwable $error) {
            $pdo->rollBack();
            error_log('Admin setup failed: ' . $error->getMessage());
            flash('error', 'Failed to create administrator');
            redirect('/setup');
        }

        flash('success', 'Admin account created. You can now log in.');
        redirect('/login');
    }

    public static function login(): void
    {
        requireCsrf();
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        if (!$email || !$password) {
            flash('error', 'Email and password are required');
            redirect('/login');
        }

        $stmt = db()->prepare('SELECT admin_id, name, email, password_hash FROM admins WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            flash('error', 'Invalid email or password');
            redirect('/login');
        }

        session_regenerate_id(true);
        $_SESSION['admin'] = [
            'id' => (int) $admin['admin_id'],
            'name' => $admin['name'],
            'email' => $admin['email'],
        ];

        ActivityLogger::log((int) $admin['admin_id'], $admin['name'], 'LOGIN', 'admin',
            (string) $admin['admin_id'], 'Admin logged in');
        redirect('/dashboard');
    }

    public static function logout(): void
    {
        requireCsrf();
        $admin = $_SESSION['admin'] ?? null;
        if ($admin) {
            ActivityLogger::log((int) $admin['id'], (string) $admin['name'], 'LOGOUT', 'admin',
                (string) $admin['id'], 'Admin logged out');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'],
                $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirect('/login');
    }
}
