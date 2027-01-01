<?php

declare(strict_types=1);

use TaskManager\Core\Database;
use TaskManager\Core\Request;
use TaskManager\Core\Router;
use TaskManager\Core\SessionManager;

require dirname(__DIR__) . '/vendor/autoload.php';
TaskManager\Core\Env::load(dirname(__DIR__) . '/.env');
SessionManager::start();

try {
    $router = new Router();
    require dirname(__DIR__) . '/routes/api.php';
    $router->dispatch(Request::fromGlobals(), Database::connection());
} catch (Throwable $exception) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => $exception->getMessage(),
    ], JSON_UNESCAPED_SLASHES);
}
