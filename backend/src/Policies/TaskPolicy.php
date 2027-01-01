<?php

declare(strict_types=1);

namespace TaskManager\Policies;

final class TaskPolicy
{
    public function viewAny(array $user): bool
    {
        return true;
    }
    public function view(array $user, array $task): bool
    {
        return $user['role'] === 'admin' || (int)$user['id'] === (int)$task['user_id'];
    }
    public function create(array $user): bool
    {
        return true;
    }
    public function update(array $user, array $task): bool
    {
        return $user['role'] === 'admin' || (int)$user['id'] === (int)$task['user_id'];
    }
    public function delete(array $user, array $task): bool
    {
        return $this->update($user, $task);
    }
}
