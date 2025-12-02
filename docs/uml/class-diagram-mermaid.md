# Bank Saving System - Class Diagram (Mermaid)

```mermaid
classDiagram
    class User {
        +int id
        +string uuid
        +string name
        +string email
        +string identity_number
        +string phone
        +accounts() HasMany
        +roles() BelongsToMany
    }

    class Account {
        +int id
        +string uuid
        +int user_id
        +int deposito_type_id
        +string account_number
        +decimal balance
        +date open_date
        +string status
        +user() BelongsTo
        +depositoType() BelongsTo
        +transactions() HasMany
    }

    class DepositoType {
        +int id
        +string uuid
        +string name
        +decimal yearly_return
        +int min_duration_months
        +accounts() HasMany
    }

    class Transaction {
        +int id
        +string uuid
        +int account_id
        +string type
        +decimal amount
        +decimal balance_after
        +datetime transaction_date
        +int duration_months
        +decimal interest_earned
        +string description
        +account() BelongsTo
    }

    class Role {
        +int id
        +string name
        +string guard_name
        +users() BelongsToMany
    }

    class AuthController {
        +login(request) JsonResponse
        +logout(request) JsonResponse
    }

    class AccountController {
        +index() JsonResponse
        +store(request) JsonResponse
        +withdraw(request) JsonResponse
    }

    class UserController {
        +index() JsonResponse
        +store(request) JsonResponse
        +update(id, request) JsonResponse
        +destroy(id) JsonResponse
    }

    class ReportController {
        +generateAnnualReport(request) Response
        +generateReturnAnalysis(request) Response
    }

    User "1" --> "*" Account : has
    Account "*" --> "1" DepositoType : belongs to
    Account "1" --> "*" Transaction : has
    User "*" --> "*" Role : has

    AuthController ..> User
    AccountController ..> Account
    UserController ..> User
    ReportController ..> Transaction
```

## How to View

### Option 1: GitHub/GitLab

View this file directly - they support Mermaid natively.

### Option 2: VS Code

Install "Markdown Preview Mermaid Support" extension.

### Option 3: Online

Visit: https://mermaid.live/ and paste the code above.
