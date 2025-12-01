<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Account;
use App\Models\DepositoType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(); // Seed roles and initial data
    }

    public function test_can_create_user()
    {
        $admin = User::role('Admin')->first();
        $response = $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password',
            'identity_number' => '1234567890',
            'role' => 'Customer',
            'phone' => '08123456789',
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['email' => 'newuser@example.com']);
    }

    public function test_can_update_user()
    {
        $admin = User::role('Admin')->first();
        $user = User::factory()->create();
        $user->assignRole('Customer');

        $response = $this->actingAs($admin)->put(route('users.update', $user), [
            'name' => 'Updated Name',
            'email' => $user->email,
            'identity_number' => $user->identity_number ?? '123123',
            'role' => 'Customer',
            'phone' => '08123456789',
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['name' => 'Updated Name']);
    }

    public function test_can_delete_user()
    {
        $admin = User::role('Admin')->first();
        $user = User::factory()->create();

        $response = $this->actingAs($admin)->delete(route('users.destroy', $user));

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_can_create_deposito_type()
    {
        $admin = User::role('Admin')->first();
        $response = $this->actingAs($admin)->post(route('depositos.store'), [
            'name' => 'New Deposito',
            'yearly_return' => 0.08,
            'min_duration_months' => 12,
        ]);

        $response->assertRedirect(route('depositos.index'));
        $this->assertDatabaseHas('deposito_types', ['name' => 'New Deposito']);
    }

    public function test_can_create_account()
    {
        $admin = User::role('Admin')->first();
        $customer = User::factory()->create();
        $customer->assignRole('Customer');
        $type = DepositoType::first();

        $response = $this->actingAs($admin)->post(route('accounts.store'), [
            'user_id' => $customer->id,
            'deposito_type_id' => $type->id,
            'balance' => 1000000,
        ]);

        $response->assertRedirect(route('accounts.index'));
        $this->assertDatabaseHas('accounts', ['user_id' => $customer->id, 'balance' => 1000000]);
    }

    public function test_can_generate_annual_report_pdf()
    {
        $admin = User::role('Admin')->first();
        $customer = User::role('Customer')->first();

        $response = $this->actingAs($admin)->get(route('reports.annual', [
            'user_id' => $customer->id,
            'year' => 2025,
            'format' => 'pdf',
        ]));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_can_generate_return_analysis_excel()
    {
        $admin = User::role('Admin')->first();

        $response = $this->actingAs($admin)->get(route('reports.return', [
            'period' => 'yearly',
            'format' => 'excel',
        ]));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }
}
