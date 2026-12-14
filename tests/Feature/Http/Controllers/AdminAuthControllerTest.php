<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_dashboard_request_redirects_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_authenticates_and_redirects_to_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->withSession(['before_login' => 'preserved'])
            ->post(route('admin.login.store'), [
                'email' => 'admin@example.com',
                'password' => 'password',
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('before_login', 'preserved');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_non_admin_login_is_rejected(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'user@example.com',
            'password' => 'password',
        ])
            ->assertRedirect()
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_non_admin_is_forbidden_from_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_logout_invalidates_session_and_redirects_to_login(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->withSession(['dashboard_state' => 'temporary'])
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionMissing('dashboard_state');

        $this->assertGuest();
    }
}
