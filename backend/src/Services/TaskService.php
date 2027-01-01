<?php

declare(strict_types=1);

namespace TaskManager\Services;

use TaskManager\Repositories\TaskRepository;

final class TaskService
{
    public function __construct(private TaskRepository $tasks)
    {
    }
    public function index(int $userId, string $role, array $filters): array
    {
        return $this->tasks->paginate($userId, $role, $filters);
    }
    public function store(int $userId, array $data): array
    {
        return $this->tasks->create($userId, $data);
    }
    public function update(int $id, array $data): array
    {
        return $this->tasks->update($id, $data);
    }
    public function updateStatus(int $id, string $status): array
    {
        return $this->tasks->updateStatus($id, $status);
    }
    public function delete(int $id): void
    {
        $this->tasks->delete($id);
    }
    public function find(int $id): ?array
    {
        return $this->tasks->find($id);
    }
}
