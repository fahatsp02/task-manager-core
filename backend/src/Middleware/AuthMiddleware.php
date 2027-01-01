<?php

declare(strict_types=1);

namespace TaskManager\Middleware;

use TaskManager\Core\Request;
use TaskManager\Core\Response;
use TaskManager\Core\SessionManager;

final class AuthMiddleware
{
    public function handle(Request $request): void
    {
        if (!SessionManager::userId()) {
            Response::json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }
    }
}
