# Bank Saving System - ERD (Mermaid)

```mermaid
erDiagram
    users ||--o{ accounts : "has"
    deposito_types ||--o{ accounts : "has type"
    accounts ||--o{ transactions : "has"

    users {
        bigint id PK
        varchar uuid
        varchar name
        varchar email
        varchar identity_number
        varchar phone
        varchar password
        timestamp created_at
        timestamp updated_at
    }

    deposito_types {
        bigint id PK
        varchar uuid
        varchar name
        decimal yearly_return
        int min_duration_months
        timestamp created_at
        timestamp updated_at
    }

    accounts {
        bigint id PK
        varchar uuid
        bigint user_id FK
        bigint deposito_type_id FK
        varchar account_number
        decimal balance
        date open_date
        varchar status
        timestamp created_at
        timestamp updated_at
    }

    transactions {
        bigint id PK
        varchar uuid
        bigint account_id FK
        varchar type
        decimal amount
        decimal balance_after
        timestamp transaction_date
        int duration_months
        decimal interest_earned
        text description
        timestamp created_at
        timestamp updated_at
    }
```

## How to View

### Option 1: GitHub/GitLab

Just view this file on GitHub or GitLab - they support Mermaid natively.

### Option 2: VS Code

Install the "Markdown Preview Mermaid Support" extension.

### Option 3: Online

Copy the mermaid code and paste it into: https://mermaid.live/
