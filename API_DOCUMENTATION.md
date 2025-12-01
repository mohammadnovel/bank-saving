# Bank Saving System - API Documentation

## Overview

This document provides comprehensive documentation for the Bank Saving System API, including unit tests and API specifications.

## Unit Tests

### Test Coverage

The system includes 8 comprehensive unit tests covering all critical functionality:

1. **test_withdrawal_calculation_6_months_6_percent**

    - Tests the core withdrawal formula with 6 months duration and 6% yearly return
    - Validates: 10,000,000 × 6 × (0.06 / 12) = 300,000

2. **test_withdrawal_calculation_1_month_12_percent**

    - Tests withdrawal with 1 month duration and 12% yearly return
    - Validates: 5,000,000 × 1 × (0.12 / 12) = 50,000

3. **test_withdrawal_calculation_0_months**

    - Edge case: Same-day withdrawal (0 months)
    - Validates: ending_balance = 0

4. **test_withdrawal_on_closed_account**

    - Tests error handling for already closed accounts
    - Expected: HTTP 422 with error message

5. **test_unauthorized_withdrawal**

    - Tests authorization: customer cannot withdraw from another customer's account
    - Expected: HTTP 403 Unauthorized

6. **test_admin_can_withdraw_any_account**

    - Tests admin privileges: admin can withdraw from any account
    - Expected: HTTP 200 Success

7. **test_customer_can_create_account**

    - Tests account creation functionality
    - Expected: HTTP 201 with account data

8. **test_withdrawal_with_invalid_account_id**
    - Tests validation for non-existent account
    - Expected: HTTP 422 Validation Error

### Running Tests

```bash
php artisan test --filter AccountTest
```

**Test Results:**

```
PASS  Tests\Feature\AccountTest
✓ withdrawal calculation 6 months 6 percent
✓ withdrawal calculation 1 month 12 percent
✓ withdrawal calculation 0 months
✓ withdrawal on closed account
✓ unauthorized withdrawal
✓ admin can withdraw any account
✓ customer can create account
✓ withdrawal with invalid account id

Tests:  8 passed (32 assertions)
```

---

## API Documentation

### Base URL

```
http://localhost:8000/api
```

### Authentication

All endpoints (except `/login`) require Bearer token authentication.

**Header:**

```
Authorization: Bearer {access_token}
```

---

## Endpoints

### 1. Authentication

#### POST /login

**Description:** Authenticate user and receive access token

**Request Body:**

```json
{
    "email": "admin@bank.com",
    "password": "password"
}
```

**Response (200 OK):**

```json
{
    "access_token": "1|abcdefghijklmnopqrstuvwxyz",
    "token_type": "Bearer",
    "user": {
        "id": 1,
        "name": "Admin User",
        "email": "admin@bank.com"
    }
}
```

**Response (401 Unauthorized):**

```json
{
    "message": "Invalid login details"
}
```

---

### 2. Account Management

#### GET /accounts

**Description:** Get all accounts (Admin sees all, Customer sees only their own)

**Headers:**

```
Authorization: Bearer {token}
```

**Response (200 OK):**

```json
[
    {
        "id": 1,
        "user_id": 2,
        "deposito_type_id": 1,
        "balance": "10000000.00",
        "open_date": "2023-06-01",
        "status": "active",
        "user": {
            "id": 2,
            "name": "Budi Santoso",
            "email": "budi@example.com"
        },
        "deposito_type": {
            "id": 1,
            "name": "Gold Saver",
            "yearly_return": "0.0600"
        }
    }
]
```

---

#### POST /accounts

**Description:** Open a new deposito account

**Headers:**

```
Authorization: Bearer {token}
```

**Request Body:**

```json
{
    "deposito_type_id": 1,
    "balance": 10000000,
    "user_id": 2 // Optional, Admin only
}
```

**Response (201 Created):**

```json
{
    "message": "Account created",
    "data": {
        "id": 1,
        "user_id": 2,
        "deposito_type_id": 1,
        "balance": "10000000.00",
        "open_date": "2023-12-01",
        "status": "active"
    }
}
```

---

#### POST /accounts/withdraw

**Description:** Process withdrawal and close account

**Formula:**

```
Ending Balance = Starting Balance × Duration (months) × (Yearly Return / 12)
Total Payout = Starting Balance + Ending Balance
```

**Headers:**

```
Authorization: Bearer {token}
```

**Request Body:**

```json
{
    "account_id": 1,
    "withdraw_date": "2023-12-01" // Optional, defaults to today
}
```

**Response (200 OK):**

```json
{
    "status": "success",
    "data": {
        "account_id": 1,
        "start_balance": 10000000,
        "duration_months": 6,
        "yearly_return_rate": 0.06,
        "ending_balance": 300000.0,
        "total_payout": 10300000.0
    }
}
```

**Response (422 Unprocessable Entity - Already Closed):**

```json
{
    "message": "Account already closed"
}
```

**Response (403 Forbidden - Unauthorized):**

```json
{
    "message": "Unauthorized"
}
```

---

## Calculation Examples

### Example 1: 6 Months, 6% Yearly Return

-   **Starting Balance:** Rp 10,000,000
-   **Duration:** 6 months
-   **Yearly Return:** 6% (0.06)
-   **Calculation:** 10,000,000 × 6 × (0.06 / 12) = 300,000
-   **Ending Balance:** Rp 300,000 (interest)
-   **Total Payout:** Rp 10,300,000

### Example 2: 1 Month, 12% Yearly Return

-   **Starting Balance:** Rp 5,000,000
-   **Duration:** 1 month
-   **Yearly Return:** 12% (0.12)
-   **Calculation:** 5,000,000 × 1 × (0.12 / 12) = 50,000
-   **Ending Balance:** Rp 50,000 (interest)
-   **Total Payout:** Rp 5,050,000

### Example 3: 0 Months (Same Day)

-   **Starting Balance:** Rp 1,000,000
-   **Duration:** 0 months
-   **Calculation:** 1,000,000 × 0 × (rate / 12) = 0
-   **Ending Balance:** Rp 0
-   **Total Payout:** Rp 1,000,000

---

## Test Credentials

### Admin Account

-   **Email:** admin@bank.com
-   **Password:** password
-   **Permissions:** Full access to all accounts

### Customer Accounts

**Customer 1 (Budi Santoso)**

-   **Email:** budi@example.com
-   **Password:** password
-   **Account:** Gold Saver (6% return, opened 6 months ago, balance: Rp 10,000,000)

**Customer 2 (Siti Aminah)**

-   **Email:** siti@example.com
-   **Password:** password
-   **Account:** Silver Saver (4% return, opened 1 month ago, balance: Rp 5,000,000)

---

## Postman Collection

A Postman collection has been generated at:

```
storage/app/private/scribe/collection.json
```

### Postman Environment Variables

Set these variables in your Postman environment:

| Variable           | Value                   | Description                   |
| ------------------ | ----------------------- | ----------------------------- |
| `base_url`         | `http://localhost:8000` | API base URL                  |
| `auth_token`       | `{your_token}`          | Bearer token from login       |
| `test_account_id`  | `1`                     | Valid account ID for testing  |
| `test_customer_id` | `2`                     | Valid customer ID for testing |

---

## OpenAPI Specification

An OpenAPI (Swagger) specification has been generated at:

```
storage/app/private/scribe/openapi.yaml
```

You can import this into Swagger UI or any OpenAPI-compatible tool.

---

## Interactive Documentation

The system includes interactive API documentation powered by Scribe.

**Access at:**

```
http://localhost:8000/docs
```

This provides:

-   Interactive API explorer
-   Try-it-out functionality
-   Request/response examples
-   Authentication testing

---

## Error Codes

| Code | Description                             |
| ---- | --------------------------------------- |
| 200  | Success                                 |
| 201  | Created                                 |
| 401  | Unauthorized (invalid credentials)      |
| 403  | Forbidden (insufficient permissions)    |
| 422  | Unprocessable Entity (validation error) |
| 404  | Not Found                               |

---

## Notes

1. **Non-Standard Formula:** The withdrawal calculation uses a unique formula where `ending_balance` represents interest only, not the total account balance.

2. **Account Closure:** Withdrawals automatically close the account (status changes to 'closed').

3. **Date Calculation:** Month duration is calculated using Carbon's `diffInMonths()` which returns full months only.

4. **Floating Point Precision:** Tests use delta comparison to handle floating-point arithmetic precision issues.

5. **Authorization:**
    - Customers can only access their own accounts
    - Admins can access all accounts
