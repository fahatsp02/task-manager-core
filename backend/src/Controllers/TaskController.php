<?php

declare(strict_types=1);

namespace TaskManager\Controllers;

use PDO;
use TaskManager\Core\Request;
use TaskManager\Core\Response;
use TaskManager\Core\SessionManager;
use TaskManager\Core\Validator;
use TaskManager\Policies\TaskPolicy;
use TaskManager\Repositories\TaskRepository;
use TaskManager\Repositories\UserRepository;
use TaskManager\Resources\TaskCollection;
use TaskManager\Resources\TaskResource;
use TaskManager\Services\TaskService;

final class TaskController
{
    private function context(PDO $pdo): array
    {
        $user = (new UserRepository($pdo))->find((int) SessionManager::userId());

        return $user
            ? [$user, new TaskService(new TaskRepository($pdo)), new TaskPolicy()]
            : [];
    }

    private function forbidden(): never
    {
        Response::json([
            'success' => false,
            'message' => 'Forbidden',
        ], 403);
    }

    private function validate(array $data, bool $partial = false): array
    {
        $rules = $partial ? [] : [
            'title' => 'required',
            'status' => 'required',
            'priority' => 'required',
        ];

        $errors = Validator::validate($rules, $data);

        if (isset($data['title']) && strlen(trim((string) $data['title'])) > 255) {
            $errors['title'][] = 'Title must not exceed 255 characters.';
        }

        if (isset($data['description']) && strlen((string) $data['description']) > 2000) {
            $errors['description'][] = 'Description must not exceed 2000 characters.';
        }

        if (isset($data['status']) && !in_array($data['status'], ['todo', 'in-progress', 'done'], true)) {
            $errors['status'][] = 'Invalid status.';
        }

        if (isset($data['priority']) && !in_array($data['priority'], ['low', 'medium', 'high'], true)) {
            $errors['priority'][] = 'Invalid priority.';
        }

        if (
            isset($data['due_date'])
            && $data['due_date'] !== ''
            && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['due_date'])
        ) {
            $errors['due_date'][] = 'Invalid due date.';
        }

        return $errors;
    }

    public function index(Request $request, PDO $pdo): never
    {
        [$user, $service] = $this->context($pdo);

        $result = $service->index((int) $user['id'], $user['role'], [
            'status' => $request->query('status'),
            'priority' => $request->query('priority'),
            'search' => $request->query('search'),
            'sort' => $request->query('sort', 'created_at'),
            'direction' => $request->query('direction', 'desc'),
            'page' => (int) $request->query('page', 1),
            'per_page' => (int) $request->query('per_page', 10),
        ]);

        Response::json([
            'success' => true,
            ...TaskCollection::make($result['items'], $result['pagination']),
        ]);
    }

    public function store(Request $request, PDO $pdo): never
    {
        [$user, $service] = $this->context($pdo);
        $errors = $this->validate($request->all());

        if ($errors) {
            Response::json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors,
            ], 422);
        }

        $task = $service->store((int) $user['id'], $request->all());

        Response::json([
            'success' => true,
            'data' => TaskResource::make($task),
        ], 201);
    }

    public function show(Request $request, PDO $pdo, string $id): never
    {
        [$user, $service, $policy] = $this->context($pdo);
        $task = $service->find((int) $id);

        if (!$task) {
            Response::json([
                'success' => false,
                'message' => 'Task not found',
            ], 404);
        }

        if (!$policy->view($user, $task)) {
            $this->forbidden();
        }

        Response::json([
            'success' => true,
            'data' => TaskResource::make($task),
        ]);
    }

    public function update(Request $request, PDO $pdo, string $id): never
    {
        [$user, $service, $policy] = $this->context($pdo);
        $task = $service->find((int) $id);

        if (!$task) {
            Response::json([
                'success' => false,
                'message' => 'Task not found',
            ], 404);
        }

        if (!$policy->update($user, $task)) {
            $this->forbidden();
        }

        $data = $request->all();
        $errors = $this->validate([
            'title' => $data['title'] ?? $task['title'],
            'status' => $data['status'] ?? $task['status'],
            'priority' => $data['priority'] ?? $task['priority'],
            'due_date' => $data['due_date'] ?? $task['due_date'],
            'description' => $data['description'] ?? $task['description'],
        ]);

        if ($errors) {
            Response::json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors,
            ], 422);
        }

        $merged = [
            'title' => $data['title'] ?? $task['title'],
            'description' => $data['description'] ?? $task['description'],
            'status' => $data['status'] ?? $task['status'],
            'priority' => $data['priority'] ?? $task['priority'],
            'due_date' => $data['due_date'] ?? $task['due_date'],
        ];

        Response::json([
            'success' => true,
            'data' => TaskResource::make($service->update((int) $id, $merged)),
        ]);
    }

    public function updateStatus(Request $request, PDO $pdo, string $id): never
    {
        [$user, $service, $policy] = $this->context($pdo);
        $task = $service->find((int) $id);

        if (!$task) {
            Response::json([
                'success' => false,
                'message' => 'Task not found',
            ], 404);
        }

        if (!$policy->update($user, $task)) {
            $this->forbidden();
        }

        $status = (string) $request->input('status', '');

        if (!in_array($status, ['todo', 'in-progress', 'done'], true)) {
            Response::json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => [
                    'status' => ['Invalid status.'],
                ],
            ], 422);
        }

        Response::json([
            'success' => true,
            'data' => TaskResource::make($service->updateStatus((int) $id, $status)),
        ]);
    }

    public function destroy(Request $request, PDO $pdo, string $id): never
    {
        [$user, $service, $policy] = $this->context($pdo);
        $task = $service->find((int) $id);

        if (!$task) {
            Response::json([
                'success' => false,
                'message' => 'Task not found',
            ], 404);
        }

        if (!$policy->delete($user, $task)) {
            $this->forbidden();
        }

        $service->delete((int) $id);
        Response::noContent();
    }
}
