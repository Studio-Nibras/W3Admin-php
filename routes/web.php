<?php

declare(strict_types=1);

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
if ($method === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper((string) $_POST['_method']);
}
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uri = str_replace('\\', '/', $uri);
$script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
if (str_ends_with($script, '/public/index.php')) {
    $scriptBase = substr($script, 0, -strlen('/public/index.php'));
} else {
    $scriptBase = rtrim(dirname($script), '/');
}
if ($scriptBase !== '' && str_starts_with($uri, $scriptBase)) {
    $uri = substr($uri, strlen($scriptBase));
}
if (str_starts_with($uri, '/index.php')) {
    $uri = substr($uri, strlen('/index.php'));
}
$uri = '/' . trim($uri, '/');
if ($uri === '//') $uri = '/';

if ($method === 'GET' && $uri === '/') {
    requireAuth();
    redirect('/dashboard');
}
if ($method === 'GET' && $uri === '/login') { AuthController::showLogin(); exit; }
if ($method === 'GET' && $uri === '/setup') { AuthController::setupStatus(); exit; }
if ($method === 'POST' && $uri === '/setup') { AuthController::setupAdmin(); exit; }
if ($method === 'POST' && $uri === '/login') { AuthController::login(); exit; }
if ($method === 'POST' && $uri === '/logout') { AuthController::logout(); exit; }
if ($method === 'GET' && $uri === '/dashboard') { DashboardController::index(); exit; }
if ($method === 'GET' && $uri === '/activity-logs') { ActivityController::index(); exit; }
if ($method === 'GET' && $uri === '/settings') { SettingsController::index(); exit; }
if ($method === 'POST' && $uri === '/settings/profile') { SettingsController::profile(); exit; }
if ($method === 'POST' && $uri === '/settings/password') { SettingsController::password(); exit; }

foreach (['products','categories','customers','suppliers'] as $resource) {
    if ($method === 'GET' && $uri === '/' . $resource) { ResourceController::index($resource); exit; }
    if ($method === 'POST' && $uri === '/' . $resource) { ResourceController::store($resource); exit; }
    if (preg_match('#^/' . $resource . '/([1-9][0-9]*)$#', $uri, $matches)) {
        $id = (int) $matches[1];
        if ($method === 'PUT') { ResourceController::update($resource, $id); exit; }
        if ($method === 'DELETE') { ResourceController::delete($resource, $id); exit; }
    }
}

if ($method === 'GET' && $uri === '/health') {
    try {
        db()->query('SELECT 1');
        header('Content-Type: application/json');
        echo json_encode(['status' => 'ok', 'database' => 'connected']);
    } catch (Throwable $error) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'database' => 'disconnected']);
    }
    exit;
}

http_response_code(404);
require __DIR__ . '/../resources/views/errors/404.php';
