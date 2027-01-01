<?php

declare(strict_types=1);

namespace TaskManager\Controllers;

use PDO;
use TaskManager\Core\Request;
use TaskManager\Core\Response;
use TaskManager\Core\SessionManager;
use TaskManager\Repositories\UserRepository;
use TaskManager\Services\DashboardService;

final class DashboardController
{
    public function index(Request $request, PDO $pdo): never
    {
        $user = (new UserRepository($pdo))->find((int)SessionManager::userId());
        if (!$user) {
            Response::json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }
        $data = (new DashboardService($pdo))->forUser((int)$user['id'], $user['role']);
        Response::json(['success' => true, ...$data]);
    }
}
