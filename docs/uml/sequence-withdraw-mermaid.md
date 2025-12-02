# Bank Saving System - Sequence Diagram: Withdrawal (Mermaid)

```mermaid
sequenceDiagram
    actor Customer
    participant API
    participant AccountController
    participant Account
    participant DepositoType
    participant Transaction
    participant Database

    Customer->>API: POST /api/accounts/withdraw
    activate API

    API->>AccountController: withdraw(request)
    activate AccountController

    AccountController->>AccountController: validate(account_id, withdraw_date)

    AccountController->>Account: findOrFail(account_id)
    activate Account
    Account->>Database: SELECT * FROM accounts
    Database-->>Account: account data
    Account-->>AccountController: account
    deactivate Account

    alt Account already closed
        AccountController-->>API: 422 Unprocessable Entity
        API-->>Customer: Error: Account already closed
    else Account is active
        AccountController->>DepositoType: get yearly_return
        activate DepositoType
        DepositoType-->>AccountController: yearly_return
        deactivate DepositoType

        AccountController->>AccountController: calculate months
        AccountController->>AccountController: endingBalance = startBalance × months × (yearlyReturn ÷ 12)

        AccountController->>Transaction: create(withdraw transaction)
        activate Transaction
        Transaction->>Database: INSERT INTO transactions
        Database-->>Transaction: success
        Transaction-->>AccountController: transaction
        deactivate Transaction

        AccountController->>Account: update(status = closed, balance = 0)
        activate Account
        Account->>Database: UPDATE accounts
        Database-->>Account: success
        Account-->>AccountController: updated account
        deactivate Account

        AccountController-->>API: 200 OK with withdrawal details
        API-->>Customer: Success with ending balance
    end

    deactivate AccountController
    deactivate API
```

## How to View

### Option 1: GitHub/GitLab

View this file directly - Mermaid is supported natively.

### Option 2: VS Code

Install "Markdown Preview Mermaid Support" extension.

### Option 3: Online

Visit: https://mermaid.live/
