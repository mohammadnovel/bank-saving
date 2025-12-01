<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DepositoType;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Roles
        $adminRole = Role::create(['name' => 'Admin']);
        $customerRole = Role::create(['name' => 'Customer']);

        // ========================================
        // ADMIN USER
        // ========================================
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@bank.com',
            'password' => bcrypt('password'),
            'identity_number' => 'ADM001',
            'phone' => '081234567890',
        ]);
        $admin->assignRole($adminRole);

        // ========================================
        // DEPOSITO TYPES
        // ========================================
        $depositoTypes = [
            'Bronze Saver' => ['rate' => 0.0300, 'months' => 1],
            'Silver Saver' => ['rate' => 0.0400, 'months' => 3],
            'Gold Saver' => ['rate' => 0.0600, 'months' => 6],
            'Platinum Saver' => ['rate' => 0.0800, 'months' => 12],
            'Diamond Saver' => ['rate' => 0.1000, 'months' => 24],
        ];

        $types = [];
        foreach ($depositoTypes as $name => $config) {
            $types[$name] = DepositoType::create([
                'name' => $name,
                'yearly_return' => $config['rate'],
                'min_duration_months' => $config['months'],
            ]);
        }

        // ========================================
        // CUSTOMERS WITH REALISTIC DATA
        // ========================================
        $customerData = [
            ['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'id' => '3201234567890001', 'phone' => '081234567891'],
            ['name' => 'Siti Aminah', 'email' => 'siti@example.com', 'id' => '3201234567890002', 'phone' => '081234567892'],
            ['name' => 'Ahmad Wijaya', 'email' => 'ahmad@example.com', 'id' => '3201234567890003', 'phone' => '081234567893'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@example.com', 'id' => '3201234567890004', 'phone' => '081234567894'],
            ['name' => 'Rudi Hartono', 'email' => 'rudi@example.com', 'id' => '3201234567890005', 'phone' => '081234567895'],
            ['name' => 'Rina Susanti', 'email' => 'rina@example.com', 'id' => '3201234567890006', 'phone' => '081234567896'],
            ['name' => 'Eko Prasetyo', 'email' => 'eko@example.com', 'id' => '3201234567890007', 'phone' => '081234567897'],
            ['name' => 'Maya Sari', 'email' => 'maya@example.com', 'id' => '3201234567890008', 'phone' => '081234567898'],
            ['name' => 'Hendra Gunawan', 'email' => 'hendra@example.com', 'id' => '3201234567890009', 'phone' => '081234567899'],
            ['name' => 'Lina Marlina', 'email' => 'lina@example.com', 'id' => '3201234567890010', 'phone' => '081234567800'],
            ['name' => 'Agus Salim', 'email' => 'agus@example.com', 'id' => '3201234567890011', 'phone' => '081234567801'],
            ['name' => 'Fitri Handayani', 'email' => 'fitri@example.com', 'id' => '3201234567890012', 'phone' => '081234567802'],
            ['name' => 'Bambang Suryadi', 'email' => 'bambang@example.com', 'id' => '3201234567890013', 'phone' => '081234567803'],
            ['name' => 'Nurul Hidayah', 'email' => 'nurul@example.com', 'id' => '3201234567890014', 'phone' => '081234567804'],
            ['name' => 'Dedi Kurniawan', 'email' => 'dedi@example.com', 'id' => '3201234567890015', 'phone' => '081234567805'],
            ['name' => 'Sri Wahyuni', 'email' => 'sri@example.com', 'id' => '3201234567890016', 'phone' => '081234567806'],
            ['name' => 'Joko Widodo', 'email' => 'joko@example.com', 'id' => '3201234567890017', 'phone' => '081234567807'],
            ['name' => 'Ani Yudhoyono', 'email' => 'ani@example.com', 'id' => '3201234567890018', 'phone' => '081234567808'],
            ['name' => 'Tono Sumarno', 'email' => 'tono@example.com', 'id' => '3201234567890019', 'phone' => '081234567809'],
            ['name' => 'Wati Kusuma', 'email' => 'wati@example.com', 'id' => '3201234567890020', 'phone' => '081234567810'],
        ];

        foreach ($customerData as $data) {
            $customer = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => bcrypt('password'),
                'identity_number' => $data['id'],
                'phone' => $data['phone'],
            ]);
            $customer->assignRole($customerRole);

            // Each customer gets 1-3 accounts with different deposito types
            $numAccounts = rand(1, 3);
            $typeKeys = array_keys($types);

            for ($i = 0; $i < $numAccounts; $i++) {
                $typeKey = $typeKeys[array_rand($typeKeys)];
                $depositoType = $types[$typeKey];

                // Random start date between 2022 and 2024
                $startYear = rand(2022, 2024);
                $startMonth = rand(1, 12);
                $openDate = Carbon::create($startYear, $startMonth, 1);

                // Random initial balance between 5M and 100M
                $initialBalance = rand(5000000, 100000000);

                $account = Account::create([
                    'user_id' => $customer->id,
                    'deposito_type_id' => $depositoType->id,
                    'balance' => $initialBalance,
                    'open_date' => $openDate,
                    'status' => rand(0, 10) > 2 ? 'active' : 'closed', // 80% active
                ]);

                // Generate deposit transactions
                $currentDate = $openDate->copy();
                $endDate = $account->status === 'closed'
                    ? Carbon::create(2025, rand(1, 11), rand(1, 28))
                    : Carbon::now();

                // Initial deposit
                Transaction::create([
                    'account_id' => $account->id,
                    'type' => 'deposit',
                    'amount' => $initialBalance,
                    'transaction_date' => $openDate,
                    'balance_after' => $initialBalance,
                ]);

                $currentBalance = $initialBalance;

                // Generate monthly deposits and yearly returns
                while ($currentDate->lt($endDate)) {
                    $currentDate->addMonth();

                    if ($currentDate->gt($endDate))
                        break;

                    // Monthly deposit (70% chance)
                    if (rand(1, 10) <= 7) {
                        $depositAmount = rand(500000, 10000000);
                        $currentBalance += $depositAmount;

                        Transaction::create([
                            'account_id' => $account->id,
                            'type' => 'deposit',
                            'amount' => $depositAmount,
                            'transaction_date' => $currentDate->copy(),
                            'balance_after' => $currentBalance,
                        ]);
                    }

                    // Yearly return (at the end of each year)
                    if ($currentDate->month === 12) {
                        $monthsInYear = 12;
                        $yearlyReturn = $currentBalance * $monthsInYear * ($depositoType->yearly_return / 12);
                        $currentBalance += $yearlyReturn;

                        Transaction::create([
                            'account_id' => $account->id,
                            'type' => 'deposit',
                            'amount' => $yearlyReturn,
                            'transaction_date' => $currentDate->copy()->endOfYear(),
                            'balance_after' => $currentBalance,
                            'description' => 'Yearly Return - ' . $currentDate->year,
                        ]);
                    }
                }

                // If account is closed, create withdrawal transaction
                if ($account->status === 'closed') {
                    $withdrawalDate = $endDate;
                    $monthsHeld = $openDate->diffInMonths($withdrawalDate);

                    // Use the formula from spec: Starting Balance * Months * (Yearly Return / 12)
                    $endingBalance = $initialBalance * $monthsHeld * ($depositoType->yearly_return / 12);

                    Transaction::create([
                        'account_id' => $account->id,
                        'type' => 'withdraw',
                        'amount' => $endingBalance,
                        'transaction_date' => $withdrawalDate,
                        'balance_after' => 0,
                        'description' => 'Account Closure - Duration: ' . $monthsHeld . ' months',
                        'duration_months' => $monthsHeld,
                        'interest_earned' => $endingBalance,
                    ]);

                    $account->update(['balance' => 0]);
                } else {
                    $account->update(['balance' => $currentBalance]);
                }
            }
        }
    }
}
