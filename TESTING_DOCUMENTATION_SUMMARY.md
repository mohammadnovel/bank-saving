# Bank Saving System - Testing & Documentation Summary

## ✅ Unit Tests Implemented

### Test Suite: AccountTest.php

Location: `tests/Feature/AccountTest.php`

**8 Comprehensive Tests - All Passing ✓**

1. ✓ `test_withdrawal_calculation_6_months_6_percent`
    - Validates core formula: 10M × 6 × (0.06/12) = 300K
2. ✓ `test_withdrawal_calculation_1_month_12_percent`
    - Validates: 5M × 1 × (0.12/12) = 50K
3. ✓ `test_withdrawal_calculation_0_months`
    - Edge case: Same-day withdrawal = 0 interest
4. ✓ `test_withdrawal_on_closed_account`
    - Error handling: HTTP 422
5. ✓ `test_unauthorized_withdrawal`
    - Authorization: HTTP 403
6. ✓ `test_admin_can_withdraw_any_account`
    - Admin privileges verified
7. ✓ `test_customer_can_create_account`
    - Account creation: HTTP 201
8. ✓ `test_withdrawal_with_invalid_account_id`
    - Validation: HTTP 422

**Test Results:**

```
Tests:  8 passed (32 assertions)
Duration: 0.49s
```

**Run Tests:**

```bash
php artisan test --filter AccountTest
```

---

## 📚 API Documentation

### 1. Interactive Documentation (Scribe)

**URL:** `http://localhost:8000/docs`

Features:

-   Interactive API explorer
-   Try-it-out functionality
-   Request/response examples
-   Auto-generated from code annotations

**Files Generated:**

-   `resources/views/scribe/index.blade.php` - Interactive HTML docs
-   `public/vendor/scribe/` - Static assets

### 2. Postman Collection

**Location:** `storage/app/private/scribe/collection.json`

Import this into Postman for ready-to-use API testing.

**Environment Variables:**

```json
{
    "base_url": "http://localhost:8000",
    "auth_token": "{your_token_here}",
    "test_account_id": "1",
    "test_customer_id": "2"
}
```

### 3. OpenAPI Specification

**Location:** `storage/app/private/scribe/openapi.yaml`

Compatible with:

-   Swagger UI
-   Postman
-   Insomnia
-   Any OpenAPI 3.0 tool

### 4. Markdown Documentation

**Location:** `API_DOCUMENTATION.md`

Complete reference including:

-   All endpoints with examples
-   Authentication guide
-   Test credentials
-   Calculation examples
-   Error codes

---

## 🔑 Test Credentials

### Admin

```
Email: admin@bank.com
Password: password
```

### Customer 1 (Budi Santoso)

```
Email: budi@example.com
Password: password
Account: Gold Saver (6%, 10M, opened 6 months ago)
```

### Customer 2 (Siti Aminah)

```
Email: siti@example.com
Password: password
Account: Silver Saver (4%, 5M, opened 1 month ago)
```

---

## 📋 API Endpoints Summary

### Authentication

-   `POST /api/login` - Get access token

### Account Management

-   `GET /api/accounts` - List accounts
-   `POST /api/accounts` - Create account
-   `POST /api/accounts/withdraw` - Withdraw & close account

---

## 🧮 Withdrawal Formula

```
Ending Balance = Starting Balance × Duration (months) × (Yearly Return / 12)
Total Payout = Starting Balance + Ending Balance
```

**Example:**

-   Balance: Rp 10,000,000
-   Duration: 6 months
-   Rate: 6% (0.06)
-   Interest: 10M × 6 × (0.06/12) = Rp 300,000
-   Total: Rp 10,300,000

---

## 🚀 Quick Start

### 1. Start Server

```bash
cd bank-saving-system
php artisan serve
```

### 2. Run Tests

```bash
php artisan test
```

### 3. View API Docs

Open browser: `http://localhost:8000/docs`

### 4. Test with Postman

1. Import `storage/app/private/scribe/collection.json`
2. Set environment variables
3. Login to get token
4. Test endpoints

---

## 📁 Documentation Files

| File                                         | Description            |
| -------------------------------------------- | ---------------------- |
| `API_DOCUMENTATION.md`                       | Complete API reference |
| `tests/Feature/AccountTest.php`              | Unit tests             |
| `storage/app/private/scribe/collection.json` | Postman collection     |
| `storage/app/private/scribe/openapi.yaml`    | OpenAPI spec           |
| `resources/views/scribe/index.blade.php`     | Interactive docs       |

---

## ✨ Features Implemented

✅ Comprehensive unit tests (8 tests, 32 assertions)
✅ Interactive API documentation (Scribe)
✅ Postman collection export
✅ OpenAPI/Swagger specification
✅ Detailed markdown documentation
✅ Code annotations for auto-documentation
✅ Test credentials and examples
✅ Error handling validation
✅ Authorization testing
