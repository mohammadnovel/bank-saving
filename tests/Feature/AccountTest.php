<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Account;
use App\Models\DepositoType;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        Role::create(['name' => 'Admin']);
        Role::create(['name' => 'Customer']);
    }

    /**
     * Test withdrawal calculation with 6 months duration and 6% yearly return
     */
    public function test_withdrawal_calculation_6_months_6_percent(): void
    {
        // Arrange
        $customer = User::factory()->create();
        $customer->assignRole('Customer');

        $depositoType = DepositoType::create([
            'name' => 'Gold Saver',
            'yearly_return' => 0.0600, // 6%
            'min_duration_months' => 6,
        ]);

        $account = Account::create([
            'user_id' => $customer->id,
            'deposito_type_id' => $depositoType->id,
            'balance' => 10000000, // 10 million
            'open_date' => Carbon::now()->subMonths(6),
            'status' => 'active',
        ]);

        // Act
        $response = $this->actingAs($customer, 'sanctum')
            ->postJson('/api/accounts/withdraw', [
                'account_id' => $account->id,
            ]);

        // Assert
        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    'account_id',
                    'start_balance',
                    'duration_months',
                    'yearly_return_rate',
                    'ending_balance',
                    'total_payout',
                ]
            ]);

        $data = $response->json('data');
        $this->assertEquals(10000000, $data['start_balance']);
        $this->assertEquals(0.06, $data['yearly_return_rate']);
        // Allow for floating point precision issues
        $this->assertEqualsWithDelta(6, $data['duration_months'], 0.1);
        $this->assertEqualsWithDelta(300000.00, $data['ending_balance'], 1);
        $this->assertEqualsWithDelta(10300000.00, $data['total_payout'], 1);

        // Verify account is closed
        $this->assertDatabaseHas('accounts', [
            'id' => $account->id,
            'status' => 'closed',
        ]);
    }

    /**
     * Test withdrawal calculation with 1 month duration and 12% yearly return
     */
    public function test_withdrawal_calculation_1_month_12_percent(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('Customer');

        $depositoType = DepositoType::create([
            'name' => 'Premium Saver',
            'yearly_return' => 0.1200, // 12%
            'min_duration_months' => 1,
        ]);

        $account = Account::create([
            'user_id' => $customer->id,
            'deposito_type_id' => $depositoType->id,
            'balance' => 5000000, // 5 million
            'open_date' => Carbon::now()->subMonths(1),
            'status' => 'active',
        ]);

        $response = $this->actingAs($customer, 'sanctum')
            ->postJson('/api/accounts/withdraw', [
                'account_id' => $account->id,
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => ['ending_balance']
            ]);

        $data = $response->json('data');
        // 5000000 * 1 * (0.12 / 12) = 50000
        $this->assertEqualsWithDelta(50000.00, $data['ending_balance'], 1);
    }

    /**
     * Test withdrawal with 0 months (same day withdrawal)
     */
    public function test_withdrawal_calculation_0_months(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('Customer');

        $depositoType = DepositoType::create([
            'name' => 'Flexible Saver',
            'yearly_return' => 0.0500,
            'min_duration_months' => 0,
        ]);

        $account = Account::create([
            'user_id' => $customer->id,
            'deposito_type_id' => $depositoType->id,
            'balance' => 1000000,
            'open_date' => Carbon::now(),
            'status' => 'active',
        ]);

        $response = $this->actingAs($customer, 'sanctum')
            ->postJson('/api/accounts/withdraw', [
                'account_id' => $account->id,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'ending_balance' => 0.00, // 0 months = no interest
                ]
            ]);
    }

    /**
     * Test withdrawal on already closed account
     */
    public function test_withdrawal_on_closed_account(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('Customer');

        $depositoType = DepositoType::create([
            'name' => 'Test Saver',
            'yearly_return' => 0.0500,
            'min_duration_months' => 1,
        ]);

        $account = Account::create([
            'user_id' => $customer->id,
            'deposito_type_id' => $depositoType->id,
            'balance' => 1000000,
            'open_date' => Carbon::now()->subMonths(3),
            'status' => 'closed',
        ]);

        $response = $this->actingAs($customer, 'sanctum')
            ->postJson('/api/accounts/withdraw', [
                'account_id' => $account->id,
            ]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Account already closed'
            ]);
    }

    /**
     * Test unauthorized withdrawal (customer trying to withdraw another customer's account)
     */
    public function test_unauthorized_withdrawal(): void
    {
        $customer1 = User::factory()->create();
        $customer1->assignRole('Customer');

        $customer2 = User::factory()->create();
        $customer2->assignRole('Customer');

        $depositoType = DepositoType::create([
            'name' => 'Test Saver',
            'yearly_return' => 0.0500,
            'min_duration_months' => 1,
        ]);

        $account = Account::create([
            'user_id' => $customer2->id,
            'deposito_type_id' => $depositoType->id,
            'balance' => 1000000,
            'open_date' => Carbon::now()->subMonths(3),
            'status' => 'active',
        ]);

        $response = $this->actingAs($customer1, 'sanctum')
            ->postJson('/api/accounts/withdraw', [
                'account_id' => $account->id,
            ]);

        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Unauthorized'
            ]);
    }

    /**
     * Test admin can withdraw any account
     */
    public function test_admin_can_withdraw_any_account(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $customer = User::factory()->create();
        $customer->assignRole('Customer');

        $depositoType = DepositoType::create([
            'name' => 'Test Saver',
            'yearly_return' => 0.0600,
            'min_duration_months' => 1,
        ]);

        $account = Account::create([
            'user_id' => $customer->id,
            'deposito_type_id' => $depositoType->id,
            'balance' => 2000000,
            'open_date' => Carbon::now()->subMonths(3),
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/accounts/withdraw', [
                'account_id' => $account->id,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ]);
    }

    /**
     * Test account creation
     */
    public function test_customer_can_create_account(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('Customer');

        $depositoType = DepositoType::create([
            'name' => 'Test Saver',
            'yearly_return' => 0.0500,
            'min_duration_months' => 1,
        ]);

        $response = $this->actingAs($customer, 'sanctum')
            ->postJson('/api/accounts', [
                'deposito_type_id' => $depositoType->id,
                'balance' => 5000000,
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Account created',
            ]);

        $this->assertDatabaseHas('accounts', [
            'user_id' => $customer->id,
            'deposito_type_id' => $depositoType->id,
            'balance' => 5000000,
            'status' => 'active',
        ]);
    }

    /**
     * Test account not found
     */
    public function test_withdrawal_with_invalid_account_id(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('Customer');

        $response = $this->actingAs($customer, 'sanctum')
            ->postJson('/api/accounts/withdraw', [
                'account_id' => 99999,
            ]);

        // Laravel validation returns 422 for invalid exists rule
        $response->assertStatus(422);
    }
}
