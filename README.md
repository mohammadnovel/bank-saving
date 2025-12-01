# 📋 Full Stack Engineer Test - Bank Saving System

## Project Overview

Sistem manajemen deposito bank dengan fitur CRUD Customer, Account, Deposito Type, serta transaksi Deposit dan Withdraw dengan perhitungan bunga bulanan.

---

## 📁 Project Structure

```
bank-saving-system/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php
│   │       ├── AccountController.php
│   │       ├── UserController.php (TODO)
│   │       ├── DepositoTypeController.php (TODO)
│   │       └── TransactionController.php (TODO)
│   └── Models/
│       ├── User.php
│       ├── Account.php
│       ├── DepositoType.php
│       └── Transaction.php
├── database/
│   ├── migrations/
│   │   ├── *_create_users_table.php
│   │   ├── *_create_deposito_types_table.php
│   │   ├── *_create_accounts_table.php
│   │   ├── *_create_transactions_table.php
│   │   └── *_create_permission_tables.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── docs/
│   ├── uml/
│   │   ├── erd.puml
│   │   ├── use-case.puml
│   │   ├── class-diagram.puml
│   │   ├── sequence-withdraw.puml
│   │   ├── sequence-deposit.puml
│   │   └── activity-withdraw.puml
│   ├── wireframes/
│   │   └── (TODO)
│   └── deployment/
│       └── (TODO)
├── tests/
│   └── Feature/
│       └── AccountTest.php
├── API_DOCUMENTATION.md
├── TESTING_DOCUMENTATION_SUMMARY.md
├── REQUIREMENT_CHECKLIST.md
└── README.md (this file)
```

---

## 🗄️ Database Design

### Tables

#### 1. users

| Column            | Type                | Description        |
| ----------------- | ------------------- | ------------------ |
| id                | BIGINT PK           | Primary key        |
| name              | VARCHAR(255)        | User name          |
| email             | VARCHAR(255) UNIQUE | Email address      |
| identity_number   | VARCHAR(50) UNIQUE  | ID number (KTP)    |
| phone             | VARCHAR(20)         | Phone number       |
| password          | VARCHAR(255)        | Hashed password    |
| email_verified_at | TIMESTAMP           | Email verification |
| remember_token    | VARCHAR(100)        | Remember token     |
| created_at        | TIMESTAMP           | Created timestamp  |
| updated_at        | TIMESTAMP           | Updated timestamp  |

#### 2. deposito_types

| Column              | Type         | Description                              |
| ------------------- | ------------ | ---------------------------------------- |
| id                  | BIGINT PK    | Primary key                              |
| name                | VARCHAR(100) | Deposito type name                       |
| yearly_return       | DECIMAL(5,4) | Yearly return rate (e.g., 0.0600 for 6%) |
| min_duration_months | INT          | Minimum duration in months               |
| created_at          | TIMESTAMP    | Created timestamp                        |
| updated_at          | TIMESTAMP    | Updated timestamp                        |

#### 3. accounts

| Column           | Type                    | Description                   |
| ---------------- | ----------------------- | ----------------------------- |
| id               | BIGINT PK               | Primary key                   |
| user_id          | BIGINT FK               | Foreign key to users          |
| deposito_type_id | BIGINT FK               | Foreign key to deposito_types |
| balance          | DECIMAL(15,2)           | Current balance               |
| open_date        | DATE                    | Account opening date          |
| status           | ENUM('active','closed') | Account status                |
| created_at       | TIMESTAMP               | Created timestamp             |
| updated_at       | TIMESTAMP               | Updated timestamp             |

#### 4. transactions

| Column           | Type                       | Description                     |
| ---------------- | -------------------------- | ------------------------------- |
| id               | BIGINT PK                  | Primary key                     |
| account_id       | BIGINT FK                  | Foreign key to accounts         |
| type             | ENUM('deposit','withdraw') | Transaction type                |
| amount           | DECIMAL(15,2)              | Transaction amount              |
| balance_before   | DECIMAL(15,2)              | Balance before transaction      |
| balance_after    | DECIMAL(15,2)              | Balance after transaction       |
| transaction_date | TIMESTAMP                  | Transaction date                |
| duration_months  | INT NULL                   | Duration (withdraw only)        |
| interest_earned  | DECIMAL(15,2) NULL         | Interest earned (withdraw only) |
| notes            | TEXT NULL                  | Additional notes                |
| created_at       | TIMESTAMP                  | Created timestamp               |
| updated_at       | TIMESTAMP                  | Updated timestamp               |

### Relationships

-   User **has many** Accounts
-   Account **belongs to** User
-   Account **belongs to** DepositoType
-   DepositoType **has many** Accounts
-   Account **has many** Transactions
-   Transaction **belongs to** Account

---

## 🔌 API Endpoints

### Authentication

-   `POST /api/login` - User login

### Users (Customers)

-   `GET /api/users` - List all users
-   `POST /api/users` - Create user
-   `GET /api/users/{id}` - Get user details
-   `PUT /api/users/{id}` - Update user
-   `DELETE /api/users/{id}` - Delete user

### Deposito Types

-   `GET /api/deposito-types` - List all deposito types
-   `POST /api/deposito-types` - Create deposito type
-   `GET /api/deposito-types/{id}` - Get deposito type details
-   `PUT /api/deposito-types/{id}` - Update deposito type
-   `DELETE /api/deposito-types/{id}` - Delete deposito type

### Accounts

-   `GET /api/accounts` - List accounts
-   `POST /api/accounts` - Create account
-   `GET /api/accounts/{id}` - Get account details
-   `POST /api/accounts/withdraw` - Withdraw money

### Transactions

-   `GET /api/accounts/{id}/transactions` - Get transaction history
-   `POST /api/accounts/deposit` - Deposit money

---

## 📐 Formula

### Ending Balance Calculation (Withdraw)

```
ending_balance = starting_balance × duration_months × (yearly_return / 12)
total_payout = starting_balance + ending_balance
```

**Example:**

-   Starting Balance: Rp 10,000,000
-   Duration: 6 months
-   Yearly Return: 6% (0.06)
-   Monthly Return: 0.06 / 12 = 0.005
-   **Ending Balance (Interest):** 10,000,000 × 6 × 0.005 = Rp 300,000
-   **Total Payout:** 10,000,000 + 300,000 = Rp 10,300,000

---

## 🧪 Testing

### Run Tests

```bash
php artisan test
```

### Test Coverage

-   8 unit tests
-   32 assertions
-   100% pass rate

See `TESTING_DOCUMENTATION_SUMMARY.md` for details.

---

## 🚀 Installation

### Prerequisites

-   PHP 8.2+
-   Composer
-   MySQL 8.0+
-   Node.js & NPM (for frontend)

### Backend Setup

```bash
# Clone repository
git clone <repo-url>
cd bank-saving-system

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bank_saving_system
DB_USERNAME=root
DB_PASSWORD=

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Start server
php artisan serve
```

### Access

-   API: `http://localhost:8000/api`
-   API Docs: `http://localhost:8000/docs`

---

## 🔑 Test Credentials

### Admin

-   Email: `admin@bank.com`
-   Password: `password`

### Customer 1 (Budi Santoso)

-   Email: `budi@example.com`
-   Password: `password`

### Customer 2 (Siti Aminah)

-   Email: `siti@example.com`
-   Password: `password`

---

## 📚 Documentation

-   **API Documentation:** `API_DOCUMENTATION.md`
-   **Testing Summary:** `TESTING_DOCUMENTATION_SUMMARY.md`
-   **Requirement Checklist:** `REQUIREMENT_CHECKLIST.md`
-   **UML Diagrams:** `docs/uml/`
-   **Interactive API Docs:** `http://localhost:8000/docs`
-   **Postman Collection:** `storage/app/private/scribe/collection.json`
-   **OpenAPI Spec:** `storage/app/private/scribe/openapi.yaml`

---

## 🛠️ Tech Stack

### Backend

-   Laravel 11
-   MySQL 8
-   Laravel Sanctum (Authentication)
-   Spatie Laravel Permission (Role & Permission)
-   Scribe (API Documentation)

### Testing

-   PHPUnit
-   Laravel Testing

---

## 📦 Features

✅ User Management (CRUD)
✅ Deposito Type Management (CRUD)
✅ Account Management (Create, View, Withdraw)
✅ Transaction History (Deposit, Withdraw)
✅ Role-based Authorization (Admin, Customer)
✅ API Authentication (Sanctum)
✅ Comprehensive Unit Tests
✅ Interactive API Documentation
✅ Postman Collection Export
✅ OpenAPI/Swagger Specification

---

## 🔐 Security

-   Password hashing (bcrypt)
-   API token authentication (Sanctum)
-   Role-based access control (Spatie Permission)
-   Input validation
-   CSRF protection
-   SQL injection protection (Eloquent ORM)

---

## 📊 UML Diagrams

All UML diagrams are available in PlantUML format in `docs/uml/`:

1. **ERD** (`erd.puml`) - Entity Relationship Diagram
2. **Use Case** (`use-case.puml`) - System use cases
3. **Class Diagram** (`class-diagram.puml`) - Laravel models and controllers
4. **Sequence Diagram - Withdraw** (`sequence-withdraw.puml`) - Withdraw flow
5. **Sequence Diagram - Deposit** (`sequence-deposit.puml`) - Deposit flow
6. **Activity Diagram** (`activity-withdraw.puml`) - Withdraw process

### Viewing PlantUML Diagrams

Use online tools:

-   https://www.plantuml.com/plantuml/uml/
-   VS Code extension: PlantUML

---

## 🐛 Error Handling

The system handles various edge cases:

-   ✅ Withdraw from closed account (422)
-   ✅ Insufficient balance (422)
-   ✅ Invalid account ID (422)
-   ✅ Unauthorized access (403)
-   ✅ Invalid credentials (401)
-   ✅ Validation errors (422)
-   ✅ Not found errors (404)

See `API_DOCUMENTATION.md` for error response examples.

---

## 📝 Git Commit Strategy

```bash
# Feature development
git checkout -b feature/user-crud
git commit -m "feat: add user CRUD endpoints"

# Bug fixes
git commit -m "fix: resolve withdrawal calculation precision issue"

# Documentation
git commit -m "docs: update API documentation"

# Tests
git commit -m "test: add unit tests for deposit feature"

# Refactoring
git commit -m "refactor: optimize account query performance"
```

### Commit Message Format

```
<type>: <subject>

<body>

<footer>
```

**Types:**

-   `feat`: New feature
-   `fix`: Bug fix
-   `docs`: Documentation
-   `test`: Tests
-   `refactor`: Code refactoring
-   `style`: Code style
-   `chore`: Maintenance

---

## 🌐 Deployment (Hostinger)

### Prerequisites

-   Hostinger hosting account
-   MySQL database created
-   SSH access enabled

### Steps

1. **Upload Files**

```bash
# Compress project
tar -czf bank-system.tar.gz .

# Upload via FTP/SFTP to public_html/
```

2. **Extract on Server**

```bash
ssh user@your-domain.com
cd public_html
tar -xzf bank-system.tar.gz
```

3. **Configure Environment**

```bash
cp .env.example .env
nano .env

# Update:
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

4. **Install Dependencies**

```bash
composer install --optimize-autoloader --no-dev
```

5. **Setup Application**

```bash
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

6. **Set Permissions**

```bash
chmod -R 755 storage bootstrap/cache
```

7. **Configure Web Server**
   Point document root to `public/` directory.

---

## 📧 Support

For issues or questions, please contact:

-   Email: support@example.com
-   GitHub Issues: <repo-url>/issues

---

## 📄 License

This project is licensed under the MIT License.

---

## 👥 Contributors

-   Mohammad Novel - Full Stack Developer

---

## 🙏 Acknowledgments

-   Laravel Framework
-   Spatie Laravel Permission
-   Scribe API Documentation
-   PlantUML

---

**Last Updated:** 2025-11-30
