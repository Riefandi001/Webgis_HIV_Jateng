<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_and_reach_the_protected_dashboard(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
            'password' => 'correct-horse-battery-staple',
        ]);

        $this->get('/login')->assertOk()->assertSee('Login Admin');

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'correct-horse-battery-staple',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get('/admin')->assertOk()->assertSee('Dashboard Admin');
    }

    public function test_non_admin_cannot_log_in_or_access_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'password' => 'correct-horse-battery-staple',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'correct-horse-battery-staple',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_and_admin_can_log_out(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)
            ->post('/logout')
            ->assertRedirect(route('peta.index'));

        $this->assertGuest();
    }

    public function test_admin_login_is_rate_limited_by_email_and_ip(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', [
                'email' => 'unknown-admin@example.test',
                'password' => 'wrong-password',
            ])->assertRedirect();
        }

        $this->post('/login', [
            'email' => 'unknown-admin@example.test',
            'password' => 'wrong-password',
        ])->assertTooManyRequests();
    }

    public function test_admin_seeder_does_not_create_a_default_account_when_configuration_is_blank(): void
    {
        Config::set('services.webgis_admin', [
            'email' => '',
            'password' => '',
        ]);

        $this->seed(AdminSeeder::class);

        $this->assertDatabaseCount('users', 0);
    }
}
