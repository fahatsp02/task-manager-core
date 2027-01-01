<?php

declare(strict_types=1);

namespace TaskManager\Core;

final class Request
{
    public function __construct(private string $method, private string $path, private array $query, private array $body, private array $headers)
    {
    }
    public static function fromGlobals(): self
    {
        $rawBody = file_get_contents('php://input');
        $jsonBody = $rawBody !== '' ? json_decode($rawBody, true) : null;
        $body = is_array($jsonBody) ? $jsonBody : $_POST;
        if (!is_array($body)) {
            $body = [];
        }
        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $headers[strtolower(str_replace('_', '-', substr($key, 5)))] = (string)$value;
            }
        }
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        return new self(strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'), $path, $_GET, $body, $headers);
    }
    public function method(): string
    {
        return $this->method;
    }
    public function path(): string
    {
        return $this->path;
    }
    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }
    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $default;
    }
    public function all(): array
    {
        return $this->body;
    }
    public function header(string $name): ?string
    {
        return $this->headers[strtolower($name)] ?? null;
    }
}
