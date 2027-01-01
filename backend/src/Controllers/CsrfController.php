<?php

declare(strict_types=1);

namespace TaskManager\Controllers;

use PDO;
use TaskManager\Core\Request;
use TaskManager\Core\Response;
use TaskManager\Core\SessionManager;

final class CsrfController
{
    public function token(Request $request, PDO $pdo): never
    {
        Response::json(['success' => true, 'data' => ['csrf_token' => SessionManager::csrfToken()]]);
    }
}
