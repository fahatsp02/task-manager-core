<?php

declare(strict_types=1);

namespace TaskManager\Services;

use PDO;

final class DashboardService
{
    public function __construct(private PDO $db)
    {
    }
    public function forUser(int $userId, string $role): array
    {
        $where = $role === 'admin' ? '' : 'WHERE user_id = ?';
        $params = $role === 'admin' ? [] : [$userId];
        $sql = 'SELECT COUNT(*) AS total,SUM(status="todo") AS todo,SUM(status="in-progress") AS in_progress,SUM(status="done") AS done,SUM(due_date IS NOT NULL AND due_date<CURDATE() AND status!="done") AS overdue FROM tasks ' . $where;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $counts = $stmt->fetch();
        $result = ['total' => (int)$counts['total'], 'todo' => (int)$counts['todo'], 'in-progress' => (int)$counts['in_progress'], 'done' => (int)$counts['done'], 'overdue' => (int)$counts['overdue'], 'by_status' => ['todo' => (int)$counts['todo'], 'in-progress' => (int)$counts['in_progress'], 'done' => (int)$counts['done']]];
        if ($role === 'admin') {
            $result['total_users'] = (int)$this->db->query('SELECT COUNT(*) FROM users')->fetchColumn();
        }
        return $result;
    }
}
