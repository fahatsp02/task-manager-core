<?php

declare(strict_types=1);

namespace TaskManager\Core;

final class Response
{
    public static function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json');
        header('Cache-Control: no-store');
        echo json_encode($payload, JSON_UNESCAPED_SLASHES);
        exit;
    }
    public static function noContent(): never
    {
        http_response_code(204);
        exit;
    }
}
