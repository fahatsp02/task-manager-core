<?php

declare(strict_types=1);

namespace TaskManager\Repositories;

use PDO;

final class UserRepository
{
    public function __construct(private PDO $db)
    {
    }
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT u.*,r.name AS role FROM users u JOIN roles r ON r.id=u.role_id WHERE u.email=? LIMIT 1');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT u.*,r.name AS role FROM users u JOIN roles r ON r.id=u.role_id WHERE u.id=? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
    public function create(string $name, string $email, string $password): array
    {
        $role = $this->db->prepare('SELECT id FROM roles WHERE name=?');
        $role->execute(['user']);
        $roleId = (int)$role->fetchColumn();
        $stmt = $this->db->prepare('INSERT INTO users(role_id,name,email,password,created_at,updated_at) VALUES(?,?,?,?,NOW(),NOW())');
        $stmt->execute([$roleId, $name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        return $this->find((int)$this->db->lastInsertId());
    }
}
