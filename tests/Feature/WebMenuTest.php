<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_page_can_be_rendered(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/users');
        $response->assertStatus(200);
    }

    public function test_accounts_page_can_be_rendered(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/accounts');
        $response->assertStatus(200);
    }

    public function test_depositos_page_can_be_rendered(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/depositos');
        $response->assertStatus(200);
    }

    public function test_transactions_page_can_be_rendered(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/transactions');
        $response->assertStatus(200);
    }

    public function test_reports_page_can_be_rendered(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/reports');
        $response->assertStatus(200);
    }

    public function test_guests_cannot_access_menus(): void
    {
        $this->get('/users')->assertRedirect('/login');
        $this->get('/accounts')->assertRedirect('/login');
        $this->get('/depositos')->assertRedirect('/login');
        $this->get('/transactions')->assertRedirect('/login');
        $this->get('/reports')->assertRedirect('/login');
    }
}
