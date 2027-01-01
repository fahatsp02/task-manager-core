<?php

declare(strict_types=1);

use TaskManager\Controllers\AuthController;
use TaskManager\Controllers\DashboardController;
use TaskManager\Controllers\TaskController;
use TaskManager\Core\Router;
use TaskManager\Middleware\AuthMiddleware;
use TaskManager\Middleware\CsrfMiddleware;

$auth = new AuthMiddleware();
$csrf = new CsrfMiddleware();

$router->get('/api/csrf', [\TaskManager\Controllers\CsrfController::class, 'token']);
$router->post('/api/register', [AuthController::class, 'register']);
$router->post('/api/login', [AuthController::class, 'login']);

$router->group([$auth, $csrf], function (Router $router): void {
    $router->post('/api/logout', [AuthController::class, 'logout']);
    $router->get('/api/me', [AuthController::class, 'me']);
    $router->get('/api/dashboard', [DashboardController::class, 'index']);
    $router->apiResource('/api/tasks', TaskController::class);
    $router->patch('/api/tasks/{id}/status', [TaskController::class, 'updateStatus']);
});
