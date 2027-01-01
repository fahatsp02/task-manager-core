<?php

declare(strict_types=1);

namespace TaskManager\Core;

use PDO;
use ReflectionClass;

final class Router
{
    private array $routes = [];
    private array $groupMiddleware = [];
    public function get(string $path, array $action, array $middleware = []): void
    {
        $this->add('GET', $path, $action, $middleware);
    }
    public function post(string $path, array $action, array $middleware = []): void
    {
        $this->add('POST', $path, $action, $middleware);
    }
    public function put(string $path, array $action, array $middleware = []): void
    {
        $this->add('PUT', $path, $action, $middleware);
    }
    public function patch(string $path, array $action, array $middleware = []): void
    {
        $this->add('PATCH', $path, $action, $middleware);
    }
    public function delete(string $path, array $action, array $middleware = []): void
    {
        $this->add('DELETE', $path, $action, $middleware);
    }
    public function group(array $middleware, callable $callback): void
    {
        $previous = $this->groupMiddleware;
        $this->groupMiddleware = [...$previous, ...$middleware];
        $callback($this);
        $this->groupMiddleware = $previous;
    }
    private function add(string $method, string $path, array $action, array $middleware): void
    {
        $this->routes[] = ['method' => $method, 'path' => $path, 'action' => $action, 'middleware' => [...$this->groupMiddleware, ...$middleware]];
    }
    public function apiResource(string $path, string $controller): void
    {
        $this->get($path, [$controller, 'index']);
        $this->post($path, [$controller, 'store']);
        $this->get($path . '/{id}', [$controller, 'show']);
        $this->put($path . '/{id}', [$controller, 'update']);
        $this->patch($path . '/{id}', [$controller, 'update']);
        $this->delete($path . '/{id}', [$controller, 'destroy']);
    }
    public function dispatch(Request $request, PDO $pdo): never
    {
        foreach ($this->routes as $route) {
            $pattern = preg_replace('/\{([^}]+)\}/', '(?P<$1>[^/]+)', $route['path']);
            if (!preg_match('#^' . $pattern . '$#', $request->path(), $matches)) {
                continue;
            }
            if ($route['method'] !== $request->method()) {
                continue;
            }
            foreach ($route['middleware'] as $middleware) {
                $middleware->handle($request);
            }
            [$class,$method] = $route['action'];
            $reflection = new ReflectionClass($class);
            $constructor = $reflection->getConstructor();
            $dependencies = [];
            if ($constructor) {
                foreach ($constructor->getParameters() as $parameter) {
                    $type = $parameter->getType();
                    $dependencies[] = $type && $type->getName() === PDO::class ? $pdo : null;
                }
            }
            $controller = $reflection->newInstanceArgs($dependencies);
            $params = array_filter($matches, fn ($key) => is_string($key), ARRAY_FILTER_USE_KEY);
            $controller->{$method}($request, $pdo, ...array_values($params));
        }
        $pathMatched = false;
        foreach ($this->routes as $route) {
            $pattern = preg_replace('/\{([^}]+)\}/', '[^/]+', $route['path']);
            if (preg_match('#^' . $pattern . '$#', $request->path())) {
                $pathMatched = true;
                break;
            }
        }
        Response::json(['success' => false, 'message' => $pathMatched ? 'Method not allowed' : 'Route not found'], $pathMatched ? 405 : 404);
    }
}
