# High-Level Design

The application uses React and a Core PHP REST API. Nginx provides same-origin routing in Docker. PHP sessions provide authentication and CSRF protection.

```mermaid
flowchart LR
  Browser --> Nginx
  Nginx -->|/api| PHP
  PHP -->|PDO| MySQL
  Nginx -->|Static assets| React
```
