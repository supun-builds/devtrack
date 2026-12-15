# DevTrack ERD

```mermaid
erDiagram
 users { INT id PK; VARCHAR username; VARCHAR password_hash }
 projects { INT id PK; VARCHAR name; ENUM status }
 tasks { INT id PK; VARCHAR task_code; INT project_id FK; ENUM status; ENUM priority }
 task_history { INT id PK; INT task_id FK; ENUM from_status; ENUM to_status; DATETIME changed_at }
 projects ||--o{ tasks : contains
 tasks ||--o{ task_history : audits
```
