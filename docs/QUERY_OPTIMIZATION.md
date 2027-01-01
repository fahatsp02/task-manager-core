# Query Optimization

The application uses these indexes:

- `users(email)` unique index
- `tasks(user_id, status)`
- `tasks(user_id, created_at, id)`
- `tasks(status)`

The indexed status query reads the covering `idx_tasks_status` index. The user-status query reads `idx_tasks_user_status`, which supports the most selective task ownership and status filters. Dashboard counts use aggregate SQL rather than loading task rows into PHP.

## Actual EXPLAIN output

```text
SIMPLE u const PRIMARY PRIMARY 8 const 1 100.00
SIMPLE t ref idx_tasks_user_status,idx_tasks_user_created_id,idx_tasks_status
  idx_tasks_user_status 9 const,const 1 100.00
```

This query uses `idx_tasks_user_status` for `user_id + status` and returns only matching rows.

```text
SIMPLE tasks index idx_tasks_user_status,idx_tasks_status
  idx_tasks_status 1 NULL 1 100.00 Using index
```

The status counts are read using `idx_tasks_status` rather than a full table-row scan.
