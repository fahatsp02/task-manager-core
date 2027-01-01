# Core PHP Task Manager

A complete task-management application built with Core PHP 8.3, PDO, MySQL 8, React 18, Axios, TanStack Query and Vite.

The backend uses no PHP framework. The frontend uses Vite for development and production builds.

## Structure

```text
backend/
  database/
  public/
  routes/
  src/
  tests/
  composer.json
frontend/
  src/
  index.html
  package.json
  vite.config.js
docs/
docker/
docker-compose.yml
```

## Assessment coverage

| Task | Status |
|---|---|
| Task 1: PHP/MySQL CRUD with React and Axios | Completed |
| Task 2: Session authentication and admin/user authorization | Completed |
| Task 3: Schema, constraints, indexes, queries and EXPLAIN | Completed |
| Task 4: Docker Compose | Implemented; Docker is unavailable on this machine |
| Task 5: Node.js/PostgreSQL | Not attempted |
| Task 6: Cloud deployment | Not attempted |
| Task 7: AI agent feature | Not attempted |

Estimated implementation time: approximately 16-20 hours.

## Security and architecture

- Public registration always assigns the `user` role.
- Passwords use `password_hash()` and `password_verify()`.
- Sessions use HttpOnly cookies and `SameSite=Lax`.
- State-changing session-authenticated endpoints validate a CSRF token.
- Task authorization is centralized in `TaskPolicy`.
- Repositories use PDO prepared statements.
- Repository sorting columns are whitelisted; user input is never inserted directly into SQL.
- Axios sends session cookies and CSRF headers through `apiClient`.

## Local setup

Create the `task_manager` MySQL database, configure `backend/.env`, then run:

```powershell
cd backend
composer install
php database/migrate.php
php database/seed.php
php -S 127.0.0.1:8000 -t public
```

In another terminal:

```powershell
cd frontend
npm install
npm run dev
```

Open `http://127.0.0.1:5173`.

## Docker

Docker is currently unavailable on this machine. The provided Compose configuration starts the application at `http://localhost:8080` and phpMyAdmin at `http://localhost:8081`.

```powershell
docker compose up --build
```

## Demo accounts

- Admin: `admin@example.com` / `Admin@123`
- User: `user@example.com` / `User@123`

Demo credentials can be changed through environment variables.
