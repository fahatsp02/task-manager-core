-- User task list filtered by status
SELECT t.*, u.name AS owner_name
FROM tasks t
JOIN users u ON u.id = t.user_id
WHERE t.user_id = :user_id
  AND t.status = :status
ORDER BY t.created_at DESC, t.id DESC
LIMIT :per_page OFFSET :offset;

-- Admin task list with owner information
SELECT t.*, u.name AS owner_name, u.email AS owner_email
FROM tasks t
JOIN users u ON u.id = t.user_id
ORDER BY t.created_at DESC, t.id DESC
LIMIT :per_page OFFSET :offset;

-- Task counts by status
SELECT
  status,
  COUNT(*) AS task_count
FROM tasks
GROUP BY status;

-- Task counts for one user
SELECT
  COUNT(*) AS total,
  SUM(status = 'todo') AS todo,
  SUM(status = 'in-progress') AS in_progress,
  SUM(status = 'done') AS done
FROM tasks
WHERE user_id = :user_id;
