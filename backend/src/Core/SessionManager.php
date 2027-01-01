<?php

declare(strict_types=1);

namespace TaskManager\Core;

final class SessionManager
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        $secure = isset($_SERVER['HTTPS']) && strcasecmp((string)$_SERVER['HTTPS'], 'on') === 0;
        session_name(getenv('SESSION_NAME') ?: 'task_manager_session');
        session_set_cookie_params(['lifetime' => (int)(getenv('SESSION_LIFETIME') ?: 7200), 'path' => '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
        session_start();
        $_SESSION['last_activity'] ??= time();
        $lifetime = (int)(getenv('SESSION_LIFETIME') ?: 7200);
        if (time() - (int)$_SESSION['last_activity'] > $lifetime) {
            self::destroy();
            session_start();
        }
        $_SESSION['last_activity'] = time();
    }
    public static function userId(): ?int
    {
        return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    }
    public static function setUser(int $userId): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['last_activity'] = time();
    }
    public static function csrfToken(): string
    {
        $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
        return $_SESSION['csrf_token'];
    }
    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', (bool)$params['secure'], true);
        }session_destroy();
    }
}
