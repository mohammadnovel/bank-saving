# 📊 Dummy Data Summary

## Overview

Database telah di-seed dengan data lengkap untuk testing dan development.

---

## 👥 Users (7 total)

### Admin (1)

| Name       | Email          | Password | Identity Number | Phone        |
| ---------- | -------------- | -------- | --------------- | ------------ |
| Admin User | admin@bank.com | password | ADM001          | 081234567890 |

**Role:** Admin
**Permissions:** Full access to all features

### Customers (6)

| #   | Name          | Email             | Password | Identity Number  | Phone        | Accounts   |
| --- | ------------- | ----------------- | -------- | ---------------- | ------------ | ---------- |
| 1   | Budi Santoso  | budi@example.com  | password | 3201234567890001 | 081234567891 | 1          |
| 2   | Siti Aminah   | siti@example.com  | password | 3201234567890002 | 081234567892 | 1          |
| 3   | Ahmad Hidayat | ahmad@example.com | password | 3201234567890003 | 081234567893 | 1          |
| 4   | Dewi Lestari  | dewi@example.com  | password | 3201234567890004 | 081234567894 | 1          |
| 5   | Rudi Hartono  | rudi@example.com  | password | 3201234567890005 | 081234567895 | 2          |
| 6   | Rina Wijaya   | rina@example.com  | password | 3201234567890006 | 081234567896 | 1 (closed) |

**Role:** Customer
**Permissions:** View own accounts, request withdrawal

---

## 💰 Deposito Types (4 total)

| ID  | Name           | Yearly Return  | Monthly Return | Min Duration |
| --- | -------------- | -------------- | -------------- | ------------ |
| 1   | Gold Saver     | 6.00% (0.0600) | 0.50%          | 6 months     |
| 2   | Silver Saver   | 4.00% (0.0400) | 0.33%          | 3 months     |
| 3   | Platinum Saver | 8.00% (0.0800) | 0.67%          | 12 months    |
| 4   | Bronze Saver   | 3.00% (0.0300) | 0.25%          | 1 month      |

---

## 🏦 Accounts (8 total)

| ID  | Customer      | Deposito Type       | Balance       | Open Date     | Duration  | Status     | Notes                                  |
| --- | ------------- | ------------------- | ------------- | ------------- | --------- | ---------- | -------------------------------------- |
| 1   | Budi Santoso  | Gold Saver (6%)     | Rp 10,000,000 | 6 months ago  | 6 months  | Active     | Perfect for testing 6-month withdrawal |
| 2   | Siti Aminah   | Silver Saver (4%)   | Rp 6,000,000  | 1 month ago   | 1 month   | Active     | Has additional deposit                 |
| 3   | Ahmad Hidayat | Platinum Saver (8%) | Rp 25,000,000 | 12 months ago | 12 months | Active     | High value, long duration              |
| 4   | Dewi Lestari  | Bronze Saver (3%)   | Rp 3,000,000  | 3 months ago  | 3 months  | Active     | Low rate, short duration               |
| 5   | Rudi Hartono  | Gold Saver (6%)     | Rp 15,000,000 | 8 months ago  | 8 months  | Active     | Multiple accounts example              |
| 6   | Rudi Hartono  | Silver Saver (4%)   | Rp 7,500,000  | 4 months ago  | 4 months  | Active     | Multiple accounts example              |
| 7   | Rina Wijaya   | Gold Saver (6%)     | Rp 0          | 12 months ago | -         | **Closed** | Already withdrawn                      |

**Total Active Accounts:** 7
**Total Closed Accounts:** 1
**Total Balance (Active):** Rp 66,500,000

---

## 📝 Transactions (9 total)

### Deposits (8)

| ID  | Account    | Type    | Amount        | Date          | Notes                      |
| --- | ---------- | ------- | ------------- | ------------- | -------------------------- |
| 1   | #1 (Budi)  | Deposit | Rp 10,000,000 | 6 months ago  | Initial deposit            |
| 2   | #2 (Siti)  | Deposit | Rp 5,000,000  | 1 month ago   | Initial deposit            |
| 3   | #2 (Siti)  | Deposit | Rp 1,000,000  | 15 days ago   | Additional deposit         |
| 4   | #3 (Ahmad) | Deposit | Rp 25,000,000 | 12 months ago | Initial deposit - Platinum |
| 5   | #4 (Dewi)  | Deposit | Rp 3,000,000  | 3 months ago  | Initial deposit            |
| 6   | #5 (Rudi)  | Deposit | Rp 15,000,000 | 8 months ago  | Initial deposit - Gold     |
| 7   | #6 (Rudi)  | Deposit | Rp 7,500,000  | 4 months ago  | Initial deposit - Silver   |

### Withdrawals (1)

| ID  | Account   | Type     | Amount        | Interest   | Duration  | Date        | Notes           |
| --- | --------- | -------- | ------------- | ---------- | --------- | ----------- | --------------- |
| 8   | #7 (Rina) | Withdraw | Rp 20,600,000 | Rp 600,000 | 12 months | 30 days ago | Account closure |

**Calculation Example (Rina's withdrawal):**

-   Starting Balance: Rp 20,000,000
-   Duration: 12 months
-   Yearly Return: 6% (0.06)
-   Interest: 20,000,000 × 12 × (0.06 / 12) = Rp 600,000
-   Total Payout: 20,000,000 + 600,000 = Rp 20,600,000

---

## 🧪 Test Scenarios

### Scenario 1: Normal Withdrawal (6 months, 6%)

**Account:** Budi Santoso (#1)

-   Balance: Rp 10,000,000
-   Duration: 6 months
-   Rate: 6%
-   **Expected Interest:** 10,000,000 × 6 × 0.005 = Rp 300,000
-   **Expected Total:** Rp 10,300,000

### Scenario 2: Short Duration (1 month, 4%)

**Account:** Siti Aminah (#2)

-   Balance: Rp 6,000,000
-   Duration: 1 month
-   Rate: 4%
-   **Expected Interest:** 6,000,000 × 1 × 0.0033 = Rp 20,000
-   **Expected Total:** Rp 6,020,000

### Scenario 3: High Value, Long Duration (12 months, 8%)

**Account:** Ahmad Hidayat (#3)

-   Balance: Rp 25,000,000
-   Duration: 12 months
-   Rate: 8%
-   **Expected Interest:** 25,000,000 × 12 × 0.0067 = Rp 2,000,000
-   **Expected Total:** Rp 27,000,000

### Scenario 4: Multiple Accounts

**Customer:** Rudi Hartono

-   Account #5: Gold (Rp 15M, 8 months, 6%)
-   Account #6: Silver (Rp 7.5M, 4 months, 4%)

### Scenario 5: Closed Account

**Account:** Rina Wijaya (#7)

-   Status: Closed
-   Expected: 422 error "Account already closed"

---

## 🔑 Quick Login Credentials

### For Testing Admin Features:

```
Email: admin@bank.com
Password: password
```

### For Testing Customer Features:

```
Email: budi@example.com
Password: password
```

### For Testing Multiple Accounts:

```
Email: rudi@example.com
Password: password
```

---

## 📊 Statistics

-   **Total Users:** 7 (1 Admin + 6 Customers)
-   **Total Deposito Types:** 4
-   **Total Accounts:** 8 (7 Active + 1 Closed)
-   **Total Transactions:** 9 (8 Deposits + 1 Withdrawal)
-   **Total Active Balance:** Rp 66,500,000
-   **Average Account Balance:** Rp 9,500,000
-   **Largest Account:** Rp 25,000,000 (Ahmad Hidayat)
-   **Smallest Account:** Rp 3,000,000 (Dewi Lestari)

---

## 🎯 Coverage

### Deposito Types Coverage:

-   ✅ Gold Saver (6%) - 3 accounts
-   ✅ Silver Saver (4%) - 2 accounts
-   ✅ Platinum Saver (8%) - 1 account
-   ✅ Bronze Saver (3%) - 1 account

### Duration Coverage:

-   ✅ 1 month
-   ✅ 3 months
-   ✅ 4 months
-   ✅ 6 months
-   ✅ 8 months
-   ✅ 12 months

### Transaction Types:

-   ✅ Initial deposits
-   ✅ Additional deposits
-   ✅ Withdrawals with interest calculation
-   ✅ Account closure

### Edge Cases:

-   ✅ Multiple accounts per customer
-   ✅ Closed account
-   ✅ Various balance amounts
-   ✅ Different durations
-   ✅ All deposito types

---

## 🔄 Re-seeding Database

To reset and re-seed the database:

```bash
php artisan migrate:fresh --seed
```

**Warning:** This will delete all existing data!

---

## 📝 Notes

1. All passwords are `password` (bcrypt hashed)
2. All phone numbers start with `0812345678`
3. Identity numbers follow pattern `32012345678900XX`
4. Dates are relative to current time using Carbon
5. Transaction history is automatically created
6. Account balances match transaction history

---

**Last Updated:** 2025-11-30
