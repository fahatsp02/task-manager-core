# ER Diagram

```mermaid
erDiagram
  ROLES ||--o{ USERS : has
  USERS ||--o{ TASKS : owns
  ROLES { bigint id PK varchar name UK }
  USERS { bigint id PK bigint role_id FK varchar name varchar email UK varchar password }
  TASKS { bigint id PK bigint user_id FK varchar title enum status enum priority date due_date }
```
