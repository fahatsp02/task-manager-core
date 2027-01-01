# API Documentation

| Method | Endpoint | Auth | Description |
|---|---|---:|---|
| GET | `/api/csrf` | No | Bootstrap CSRF token |
| POST | `/api/register` | No | Register a normal user |
| POST | `/api/login` | No | Create authenticated session |
| POST | `/api/logout` | Yes | Destroy session |
| GET | `/api/me` | Yes | Current user |
| GET | `/api/dashboard` | Yes | Role-aware statistics |
| GET | `/api/tasks` | Yes | Filtered paginated tasks |
| POST | `/api/tasks` | Yes | Create task |
| GET | `/api/tasks/{id}` | Yes | Task details |
| PUT/PATCH | `/api/tasks/{id}` | Yes | Update task |
| PATCH | `/api/tasks/{id}/status` | Yes | Update status |
| DELETE | `/api/tasks/{id}` | Yes | Delete task |
