<?php

declare(strict_types=1);

namespace TaskManager\Resources;

final class TaskResource
{
    public static function make(array $task): array
    {
        return ['id' => (int)$task['id'], 'user_id' => (int)$task['user_id'], 'title' => $task['title'], 'description' => $task['description'], 'status' => $task['status'], 'priority' => $task['priority'], 'due_date' => $task['due_date'], 'created_at' => $task['created_at'], 'updated_at' => $task['updated_at'], 'user' => isset($task['owner_name']) ? ['id' => (int)$task['user_id'], 'name' => $task['owner_name'], 'email' => $task['owner_email'], 'role' => $task['owner_role']] : null];
    }
}
