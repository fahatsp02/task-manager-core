<?php

declare(strict_types=1);

namespace TaskManager\Controllers;

use PDO;
use TaskManager\Core\Request;
use TaskManager\Core\Response;
use TaskManager\Core\SessionManager;
use TaskManager\Core\Validator;
use TaskManager\Repositories\UserRepository;
use TaskManager\Resources\UserResource;
use TaskManager\Services\AuthService;

final class AuthController
{
    public function register(Request $request, PDO $pdo): never
    {
        $data = $request->all();
        $errors = Validator::validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8',
        ], $data);

        if (isset($data['name']) && strlen(trim((string) $data['name'])) > 100) {
            $errors['name'][] = 'Name must not exceed 100 characters.';
        }

        if ($errors) {
            Response::json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors,
            ], 422);
        }

        if (($data['password'] ?? null) !== ($data['password_confirmation'] ?? null)) {
            Response::json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => [
                    'password_confirmation' => ['Passwords do not match.'],
                ],
            ], 422);
        }

        $service = new AuthService(new UserRepository($pdo));

        try {
            $user = $service->register(
                (string) $data['name'],
                (string) $data['email'],
                (string) $data['password']
            );
        } catch (\PDOException $exception) {
            if ((int) $exception->errorInfo[1] === 1062) {
                Response::json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => [
                        'email' => ['Email is already registered.'],
                    ],
                ], 422);
            }

            throw $exception;
        }

        SessionManager::setUser((int) $user['id']);
        Response::json([
            'success' => true,
            'data' => UserResource::make($user),
            'csrf_token' => SessionManager::csrfToken(),
        ], 201);
    }

    public function login(Request $request, PDO $pdo): never
    {
        $data = $request->all();
        $errors = Validator::validate([
            'email' => 'required|email',
            'password' => 'required',
        ], $data);

        if ($errors) {
            Response::json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors,
            ], 422);
        }

        $service = new AuthService(new UserRepository($pdo));
        $user = $service->login((string) $data['email'], (string) $data['password']);

        if (!$user) {
            Response::json([
                'success' => false,
                'message' => 'Invalid credentials',
            ], 401);
        }

        SessionManager::setUser((int) $user['id']);
        Response::json([
            'success' => true,
            'data' => UserResource::make($user),
            'csrf_token' => SessionManager::csrfToken(),
        ]);
    }

    public function logout(Request $request, PDO $pdo): never
    {
        SessionManager::destroy();
        session_start();

        Response::json([
            'success' => true,
            'message' => 'Logged out',
        ]);
    }

    public function me(Request $request, PDO $pdo): never
    {
        $user = (new UserRepository($pdo))->find((int) SessionManager::userId());

        if (!$user) {
            SessionManager::destroy();
            Response::json([
                'success' => false,
                'message' => 'Unauthenticated',
            ], 401);
        }

        unset($user['password']);
        Response::json([
            'success' => true,
            'data' => UserResource::make($user),
            'csrf_token' => SessionManager::csrfToken(),
        ]);
    }
}
