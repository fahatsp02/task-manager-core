<?php

declare(strict_types=1);

namespace TaskManager\Repositories;

use PDO;

final class TaskRepository
{
    public function __construct(private PDO $db)
    {
    }
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT t.*,u.name AS owner_name,u.email AS owner_email,r.name AS owner_role FROM tasks t JOIN users u ON u.id=t.user_id JOIN roles r ON r.id=u.role_id WHERE t.id=?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
    public function paginate(int $userId, string $role, array $filters): array
    {
        $where = $role === 'admin' ? [] : ['t.user_id = ?'];
        $params = $role === 'admin' ? [] : [$userId];
        if (!empty($filters['status'])) {
            $where[] = 't.status=?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['priority'])) {
            $where[] = 't.priority=?';
            $params[] = $filters['priority'];
        }
        if (!empty($filters['search'])) {
            $where[] = '(t.title LIKE ? OR t.description LIKE ?)';
            $search = '%' . $filters['search'] . '%';
            $params[] = $search;
            $params[] = $search;
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $count = $this->db->prepare('SELECT COUNT(*) FROM tasks t ' . $whereSql);
        $count->execute($params);
        $total = (int)$count->fetchColumn();
        $sortColumns = ['created_at', 'due_date', 'title', 'status', 'priority'];
        $sort = in_array($filters['sort'] ?? '', $sortColumns, true) ? $filters['sort'] : $createdAt = 'created_at';
        $direction = strtolower($filters['direction'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';
        $page = max(1, (int)$filters['page']);
        $perPage = min(100, max(1, (int)$filters['per_page']));
        $offset = ($page - 1) * $perPage;
        $sql = 'SELECT t.*,u.name AS owner_name,u.email AS owner_email,r.name AS owner_role FROM tasks t JOIN users u ON u.id=t.user_id JOIN roles r ON r.id=u.role_id ' . $whereSql . ' ORDER BY t.' . $sort . ' ' . $direction . ', t.id ' . $direction . ' LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$offset;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return ['items' => $stmt->fetchAll(), 'pagination' => ['current_page' => $page, 'per_page' => $perPage, 'total' => $total, 'last_page' => max(1, (int)ceil($total / $perPage))]];
    }
    public function create(int $userId, array $data): array
    {
        $dueDate = $data['due_date'] ?? null;
        if ($dueDate === '') {
            $dueDate = null;
        }

        $stmt = $this->db->prepare('INSERT INTO tasks(user_id,title,description,status,priority,due_date,created_at,updated_at) VALUES(?,?,?,?,?,?,NOW(),NOW())');
        $stmt->execute([$userId, $data['title'], $data['description'] ?? null, $data['status'], $data['priority'], $dueDate]);
        return $this->find((int)$this->db->lastInsertId());
    }
    public function update(int $id, array $data): array
    {
        $dueDate = $data['due_date'] ?? null;
        if ($dueDate === '') {
            $dueDate = null;
        }

        $stmt = $this->db->prepare('UPDATE tasks SET title=?,description=?,status=?,priority=?,due_date=?,updated_at=NOW() WHERE id=?');
        $stmt->execute([$data['title'], $data['description'] ?? null, $data['status'], $data['priority'], $dueDate, $id]);
        return $this->find($id);
    }
    public function updateStatus(int $id, string $status): array
    {
        $stmt = $this->db->prepare('UPDATE tasks SET status=?,updated_at=NOW() WHERE id=?');
        $stmt->execute([$status, $id]);
        return $this->find($id);
    }
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM tasks WHERE id=?');
        $stmt->execute([$id]);
    }
}
