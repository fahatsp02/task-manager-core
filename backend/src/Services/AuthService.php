<?php

declare(strict_types=1);

namespace TaskManager\Services;

use TaskManager\Repositories\UserRepository;

final class AuthService
{
    public function __construct(private UserRepository $users)
    {
    }
    public function register(string $name, string $email, string $password): array
    {
        return $this->users->create($name, strtolower(trim($email)), $password);
    }
    public function login(string $email, string $password): ?array
    {
        $user = $this->users->findByEmail(strtolower(trim($email)));
        if (!$user || !password_verify($password, $user['password'])) {
            return null;
        }unset($user['password']);
        return $user;
    }
}
