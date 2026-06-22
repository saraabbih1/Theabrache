<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_is_public_but_dashboard_requires_login(): void
    {
        $this->get('/')->assertOk();
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_log_in_and_access_dashboard(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'secret-password', 'is_admin' => true]);

        $this->post(route('admin.login.store'), ['email' => 'admin@example.com', 'password' => 'secret-password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_non_admin_user_cannot_access_dashboard(): void
    {
        $user = User::create(['name' => 'Customer', 'email' => 'customer@example.com', 'password' => 'secret-password']);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }
}
