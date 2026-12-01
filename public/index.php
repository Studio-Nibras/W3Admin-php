<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/helpers/functions.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

foreach ([
    __DIR__ . '/../app/services/ActivityLogger.php',
    __DIR__ . '/../app/services/DatabaseSessionHandler.php',
    __DIR__ . '/../app/models/CrudModel.php',
    __DIR__ . '/../app/controllers/AuthController.php',
    __DIR__ . '/../app/controllers/DashboardController.php',
    __DIR__ . '/../app/controllers/ResourceController.php',
    __DIR__ . '/../app/controllers/ActivityController.php',
    __DIR__ . '/../app/controllers/SettingsController.php',
] as $file) {
    require_once $file;
}


bootApp();
require __DIR__ . '/../routes/web.php';
