<?php

declare(strict_types=1);

final class SettingsController
{
    public static function index(): void
    {
        requireAuth();
        $stmt = db()->prepare(
            'SELECT admin_id, name, email, created_at, updated_at
             FROM admins WHERE admin_id = ? LIMIT 1'
        );
        $stmt->execute([(int) $_SESSION['admin']['id']]);
        $account = $stmt->fetch();
        if (!$account) {
            flash('error', 'Admin account not found');
            redirect('/dashboard');
        }
        require __DIR__ . '/../../resources/views/pages/settings.php';
    }

    public static function profile(): void
    {
        requireAuth();
        requireCsrf();
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($name) > 100 || strlen($email) > 255) {
            flash('error', 'Please enter a valid name and email');
            redirect('/settings');
        }

        $pdo = db();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('UPDATE admins SET name = ?, email = ? WHERE admin_id = ?');
            $stmt->execute([$name, $email, (int) $_SESSION['admin']['id']]);
            ActivityLogger::log((int) $_SESSION['admin']['id'], $name, 'ACCOUNT_UPDATE',
                'admin', (string) $_SESSION['admin']['id'],
                'Updated admin profile', ['changedFields' => ['name', 'email']], $pdo);
            $pdo->commit();
            $_SESSION['admin']['name'] = $name;
            $_SESSION['admin']['email'] = $email;
            flash('success', 'Profile updated successfully.');
        } catch (PDOException $error) {
            $pdo->rollBack();
            $message = $error->getCode() === '23000'
                ? 'This email is already registered'
                : 'Failed to update profile';
            flash('error', $message);
        }
        redirect('/settings');
    }

    public static function password(): void
    {
        requireAuth();
        requireCsrf();
        $current = (string) ($_POST['currentPassword'] ?? '');
        $new = (string) ($_POST['newPassword'] ?? '');
        $confirm = (string) ($_POST['confirmPassword'] ?? '');
        if (!$current || !$new) {
            flash('error', 'Complete all password fields');
            redirect('/settings');
        }
        if (strlen($new) < 8 || strlen($new) > 72) {
            flash('error', 'New password must be between 8 and 72 characters');
            redirect('/settings');
        }
        if ($new !== $confirm) {
            flash('error', 'New password and confirmation do not match');
            redirect('/settings');
        }
        if ($current === $new) {
            flash('error', 'New password must be different from the current password');
            redirect('/settings');
        }

        $pdo = db();
        $stmt = $pdo->prepare('SELECT name, password_hash FROM admins WHERE admin_id = ?');
        $stmt->execute([(int) $_SESSION['admin']['id']]);
        $admin = $stmt->fetch();
        if (!$admin || !password_verify($current, $admin['password_hash'])) {
            flash('error', 'Current password is incorrect');
            redirect('/settings');
        }
        $pdo->beginTransaction();
        try {
            $hash = password_hash($new, PASSWORD_BCRYPT, ['cost' => 12]);
            $update = $pdo->prepare('UPDATE admins SET password_hash = ? WHERE admin_id = ?');
            $update->execute([$hash, (int) $_SESSION['admin']['id']]);
            ActivityLogger::log((int) $_SESSION['admin']['id'], $admin['name'], 'ACCOUNT_UPDATE',
                'admin', (string) $_SESSION['admin']['id'],
                'Changed admin password', ['changedFields' => ['password']], $pdo);
            $pdo->commit();
            flash('success', 'Password updated successfully.');
        } catch (Throwable $error) {
            $pdo->rollBack();
            error_log('Password update failed: ' . $error->getMessage());
            flash('error', 'Failed to update password');
        }
        redirect('/settings');
    }
}
