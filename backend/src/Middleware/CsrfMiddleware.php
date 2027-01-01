<?php

declare(strict_types=1);

namespace TaskManager\Middleware;

use TaskManager\Core\Request;
use TaskManager\Core\Response;
use TaskManager\Core\SessionManager;

final class CsrfMiddleware
{
    public function handle(Request $request): void
    {
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            if (!hash_equals(SessionManager::csrfToken(), (string)$request->header('x-csrf-token'))) {
                Response::json(['success' => false, 'message' => 'Invalid CSRF token'], 419);
            }
        }
    }
}
