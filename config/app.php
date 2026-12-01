<?php

declare(strict_types=1);

function bootApp(): void
{
    loadEnv(dirname(__DIR__) . '/.env');

    ini_set('session.gc_maxlifetime', '1440');
    ini_set('session.gc_probability', '1');
    ini_set('session.gc_divisor', '100');

    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_name('w3admin_sid');

        $options = [
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'cookie_secure' => env('APP_ENV') === 'production',
            'use_strict_mode' => true,
            'use_only_cookies' => true,
        ];

        $sessionDriver = env(
            'SESSION_DRIVER',
            env('APP_ENV') === 'production' ? 'database' : 'file'
        );

        if ($sessionDriver === 'database') {
            $handler = new DatabaseSessionHandler(db());
            session_set_save_handler($handler, true);
        }

        session_start($options);
    }

    if (empty($_SESSION['csrf_token'])) {
        csrfToken();
    }
}