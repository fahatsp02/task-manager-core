<?php

declare(strict_types=1);
require dirname(__DIR__) . '/vendor/autoload.php';
use TaskManager\Core\Database;
use TaskManager\Core\Env;

Env::load(dirname(__DIR__) . '/.env');
$pdo = Database::connection();
$pdo->exec("INSERT IGNORE INTO roles(name) VALUES ('admin'), ('user')");
$adminEmail = getenv('DEMO_ADMIN_EMAIL') ?: 'admin@example.com';
$adminPassword = getenv('DEMO_ADMIN_PASSWORD') ?: 'Admin@123';
$userEmail = getenv('DEMO_USER_EMAIL') ?: 'user@example.com';
$userPassword = getenv('DEMO_USER_PASSWORD') ?: 'User@123';
$create = function (string $email, string $name, string $password, string $role) use ($pdo): void {
    $roleId = (int)$pdo->query('SELECT id FROM roles WHERE name=' . $pdo->quote($role))->fetchColumn();
    $stmt = $pdo->prepare('INSERT IGNORE INTO users(role_id,name,email,password,created_at,updated_at) VALUES(?,?,?,?,NOW(),NOW())');
    $stmt->execute([$roleId, $name, $email, password_hash($password, PASSWORD_DEFAULT)]);
};
$create($adminEmail, 'Demo Admin', $adminPassword, 'admin');
$create($userEmail, 'Demo User', $userPassword, 'user');
echo "Database seeding completed.\n";
