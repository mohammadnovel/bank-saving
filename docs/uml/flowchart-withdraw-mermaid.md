# Bank Saving System - Flowchart: Withdrawal Process (Mermaid)

```mermaid
flowchart TD
    Start([Receive Withdrawal Request]) --> Validate[Validate account_id and withdraw_date]

    Validate --> CheckValid{Validation Passed?}

    CheckValid -->|No| ReturnValidationError[Return Validation Errors]
    ReturnValidationError --> End1([End])

    CheckValid -->|Yes| FetchAccount[Fetch Account from Database]

    FetchAccount --> CheckExists{Account Exists?}

    CheckExists -->|No| ReturnNotFound[Return Error: Account Not Found]
    ReturnNotFound --> End2([End])

    CheckExists -->|Yes| CheckStatus{Account Status is Active?}

    CheckStatus -->|No| ReturnClosed[Return Error: Account Already Closed]
    ReturnClosed --> End3([End])

    CheckStatus -->|Yes| GetType[Get Deposito Type Details]

    GetType --> CalcMonths[Calculate Duration in Months]

    CalcMonths --> CalcBalance[Calculate Ending Balance:<br/>endingBalance = startBalance × months × yearlyReturn ÷ 12]

    CalcBalance --> CreateTx[Create Withdrawal Transaction Record]

    CreateTx --> UpdateAccount[Update Account:<br/>- status = closed<br/>- balance = 0]

    UpdateAccount --> ReturnSuccess[Return Success Response:<br/>- ending balance<br/>- duration months<br/>- interest earned]

    ReturnSuccess --> End4([End])

    style Start fill:#e1f5e1
    style End1 fill:#ffe1e1
    style End2 fill:#ffe1e1
    style End3 fill:#ffe1e1
    style End4 fill:#e1f5e1
    style CalcBalance fill:#fff4e1
```

## How to View

### Option 1: GitHub/GitLab

View this file directly - Mermaid is supported natively.

### Option 2: VS Code

Install "Markdown Preview Mermaid Support" extension.

### Option 3: Online

Visit: https://mermaid.live/
