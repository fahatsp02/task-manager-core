# Core PHP Backend

The backend is a framework-free PHP 8.3 REST API.

```text
src/
  Controllers/
  Core/
  Middleware/
  Policies/
  Repositories/
  Resources/
  Services/
database/
public/
routes/
tests/
```

Run migrations and seed data:

```powershell
composer install
php database/migrate.php
php database/seed.php
php -S 127.0.0.1:8000 -t public
```
