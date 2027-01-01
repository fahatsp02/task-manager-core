# Task Manager - PHP, MySQL, React

## Overview

This repository contains a full-stack Task Manager application implemented for the
practical assessment.

- Backend: framework-free PHP 8.3, Composer PSR-4 autoloading, PDO, MySQL 8
- Frontend: React 18, React Router 7, TanStack Query, Axios, and Vite
- Authentication: PHP session cookies and CSRF protection
- Authorization: Admin and user roles
- Database: InnoDB tables, foreign keys, unique constraints, and indexes
- Containerization: Docker Compose with PHP/Apache, MySQL, Nginx, React build,
  and phpMyAdmin

## Assessment Coverage

| Assessment task | Status | Summary |
|---|---|---|
| Task 1 - Full-stack CRUD | Completed | PHP/MySQL REST API and responsive React task UI |
| Task 2 - Authentication and authorization | Completed | Registration, login, logout, session expiry, CSRF, and role policy |
| Task 3 - Database design and optimization | Completed | DDL, relationships, indexes, used queries, and EXPLAIN notes |
| Task 4 - Docker | Implemented | Dockerfiles and Docker Compose are provided |
| Task 5 - Node.js/PostgreSQL | Not attempted | Optional work was not required |
| Task 6 - AWS/GCP deployment | Not attempted | Optional work was not required |
| Task 7 - AI agent feature | Not attempted | Optional work was not required |

Estimated implementation time: approximately 16-20 hours. This assessment is
the core PHP/MySQL/React implementation; Docker is the only optional task
implemented.

## Mandatory Core Requirements

### Task 1 - CRUD

- Create, list, view, update, and delete tasks
- Task fields:
  - `title`
  - `description`
  - `status`: `todo`, `in-progress`, or `done`
  - `priority`: `low`, `medium`, or `high`
  - `due_date`
  - `user_id`
- Filter tasks by status and priority
- Search tasks by title or description
- Paginate list results
- Sort list results using a server-side whitelist
- Validate input in React and PHP
- Return sensible JSON status codes, including `401`, `403`, `404`, `422`,
  and `419`
- Show loading, empty, validation, and API error states in the React UI

### Task 2 - Authentication and Authorization

- Public registration creates a `user` account only
- Passwords use `password_hash()` and `password_verify()`
- Login creates a PHP session and rotates the session ID
- Session cookies are HttpOnly, `SameSite=Lax`, and secure when HTTPS is used
- Session activity expires according to `SESSION_LIFETIME`
- Logout destroys the session
- State-changing API requests require a matching CSRF token
- Regular users can manage only tasks owned by their account
- Admin users can view and manage tasks owned by every account
- React protected routes redirect unauthenticated users to login
- Admin-only behavior is separated through `AdminRoute`
- API authorization is centralized in `TaskPolicy`

### Task 3 - Schema and Optimization

The schema is in
[001_create_schema.sql](backend/database/migrations/001_create_schema.sql).

Core relationships:

- One role can belong to many users
- One user can own many tasks
- Task deletion cascades from its owner
- User and role foreign keys enforce referential integrity
- User emails are unique

Relevant indexes:

| Index | Purpose |
|---|---|
| `users.email` | Unique login lookup |
| `tasks(user_id, status)` | Efficient user status filtering |
| `tasks(user_id, created_at, id)` | Efficient owner ordering and pagination |
| `tasks(status)` | Efficient status filtering and counts |

The application uses PDO prepared statements. Sorting columns are whitelisted
before SQL is assembled, and client input is never inserted directly into a
query.

Used query examples are in [database/queries.sql](database/queries.sql).
Index decisions and EXPLAIN output are documented in
[docs/QUERY_OPTIMIZATION.md](docs/QUERY_OPTIMIZATION.md).

## Optional Bonus Work

Optional Docker support is implemented. Node.js/PostgreSQL, cloud deployment,
and AI agent integration were not attempted. Partial or described alternatives
are not substituted for implemented work.

Docker details:

- PHP 8.3 + Apache + Composer
- MySQL 8
- React production build
- Nginx same-origin API/static routing
- phpMyAdmin
- Docker environment variables and `.env.example`
- Startup migration and demo seeding

## Project Structure

```text
backend/
  database/
    migrations/
    migrate.php
    seed.php
  public/
  routes/
  src/
    Controllers/
    Core/
    Middleware/
    Policies/
    Repositories/
    Resources/
    Services/
  tests/
frontend/
  src/
    context/
    hooks/
    pages/
    routes/
    services/
database/
docker/
docs/
docker-compose.yml
```

## Prerequisites

Native setup:

- PHP 8.3+
- Composer 2
- MySQL 8
- Node.js 20+
- npm 10+

Docker setup:

- Docker Desktop or Docker Engine
- Docker Compose v2

The Node 20 and npm 10 requirements match React Router 7 and the Docker frontend
build image.

## Native Local Setup

1. Create the local database:

```sql
CREATE DATABASE task_manager
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

2. Copy and configure the backend environment:

```powershell
Copy-Item backend\.env.example backend\.env
```

Update `backend/.env` for native Laragon/MySQL values. The defaults shown in
the example are suitable for Docker, not for a native Laragon setup.

Native Laragon example:

```text
APP_ENV=local
APP_URL=http://127.0.0.1:8000
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=task_manager
DB_USER=root
DB_PASSWORD=
SESSION_NAME=task_manager_session
SESSION_LIFETIME=7200
```

3. Install dependencies, migrate, and seed:

```powershell
cd backend
composer install
php database/migrate.php
php database/seed.php
php -S 127.0.0.1:8000 -t public
```

4. In a second terminal, start React:

```powershell
cd frontend
npm install
npm run dev
```

Open:

- React: `http://127.0.0.1:5173`
- API health/CSRF bootstrap: `http://127.0.0.1:8000/api/csrf`

The Vite development server proxies `/api` requests to PHP.

## Docker Setup

From the repository root:

```powershell
docker compose up --build
```

Docker Compose starts:

- Application: `http://localhost:8080`
- phpMyAdmin: `http://localhost:8081`
- MySQL on internal Compose service `mysql:3306`

The Compose environment is based on `backend/.env.example`. Docker secrets and
configuration are provided through environment variables and should not be
hard-coded in application source.

Stop the application:

```powershell
docker compose down
```

Remove application data as well:

```powershell
docker compose down -v
```

Docker may need to be restarted after changing Dockerfiles or Compose
configuration. Docker was not available on the machine used for native
verification, so Docker startup could not be executed locally.

## Demo Accounts

Demo credentials can be changed through environment variables.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@example.com` | `Admin@123` |
| User | `user@example.com` | `User@123` |

Variables:

- `DEMO_ADMIN_EMAIL`
- `DEMO_ADMIN_PASSWORD`
- `DEMO_USER_EMAIL`
- `DEMO_USER_PASSWORD`

## API Summary

Full endpoint documentation is in
[docs/API_DOCUMENTATION.md](docs/API_DOCUMENTATION.md).

| Method | Endpoint | Access |
|---|---|---|
| `GET` | `/api/csrf` | Public |
| `POST` | `/api/register` | Public |
| `POST` | `/api/login` | Public |
| `POST` | `/api/logout` | Authenticated |
| `GET` | `/api/me` | Authenticated |
| `GET` | `/api/dashboard` | Authenticated |
| `GET` | `/api/tasks` | Authenticated |
| `POST` | `/api/tasks` | Authenticated |
| `GET` | `/api/tasks/{id}` | Owner or admin |
| `PUT/PATCH` | `/api/tasks/{id}` | Owner or admin |
| `PATCH` | `/api/tasks/{id}/status` | Owner or admin |
| `DELETE` | `/api/tasks/{id}` | Owner or admin |

List endpoint query parameters:

- `status`
- `priority`
- `search`
- `sort`
- `direction`
- `page`
- `per_page`

## Security Notes

- PDO prepared statements prevent SQL injection
- Passwords are never stored in plain text
- Session authentication protects task endpoints
- CSRF protection protects mutating session-authenticated requests
- Public registration cannot create an administrator
- Authorization is checked before task reads and writes
- Repository sorting is based on an allowlist
- Server-side validation returns field-level `422` errors
- Secrets belong in `.env`, which is excluded from Git

## Architecture

The high-level design is in [docs/HLD.md](docs/HLD.md), and the low-level
design is in [docs/LLD.md](docs/LLD.md). The entity relationship diagram is in
[docs/ER_DIAGRAM.md](docs/ER_DIAGRAM.md).

Backend request flow:

```text
Request
  -> Router
  -> Authentication/CSRF middleware
  -> Controller validation
  -> TaskService
  -> TaskPolicy
  -> TaskRepository
  -> PDO/MySQL
  -> JSON resource response
```

## Tests and Verification

Run backend unit tests:

```powershell
cd backend
composer test
```

Build the frontend:

```powershell
cd frontend
npm install
npm run build
npm audit
```

Verified in the development environment:

- PHP 8.3 runtime
- PHPUnit: 3 tests, 5 assertions passing
- React production build: passing
- npm audit: 0 vulnerabilities
- Unauthenticated task requests: `401`
- Unauthorized cross-user task access: `403`
- Admin and user login/logout flows: working
- User task isolation: working
- Task create/list/status/update/delete smoke tests: working

## Dependency and Runtime Versions

The Docker frontend build uses Node 20. The native setup should use Node 20 or
newer to match React Router 7 and avoid engine mismatch warnings.

## Repository Submission

Submit the Git repository or source ZIP. The README documents completed
mandatory and optional work. Commit history should show incremental backend,
frontend, database, documentation, and Docker work.
