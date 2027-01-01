<?php

declare(strict_types=1);

namespace TaskManager\Resources;

final class UserResource
{
    public static function make(array $user): array
    {
        return ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role'] ?? null, 'created_at' => $user['created_at'] ?? null];
    }
}
