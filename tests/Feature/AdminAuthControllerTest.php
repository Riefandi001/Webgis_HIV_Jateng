<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_available_without_authentication(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertViewIs('admin.auth.login')
            ->assertSee('Login Admin');
    }

    public function test_database_seeder_creates_the_default_admin_and_allows_login(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('kasus_hiv_jateng', 105);

        $admin = User::query()->where('email', 'admin@jateng-hiv.test')->firstOrFail();
        $this->assertTrue($admin->is_admin);

        $this->post('/login', [
            'email' => 'admin@jateng-hiv.test',
            'password' => 'password123',
        ])->assertRedirect(route('admin.hiv.index'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_non_admin_account_cannot_log_in_to_the_admin_portal(): void
    {
        $user = User::factory()->create([
            'email' => 'public-user@example.test',
            'password' => 'user-password',
        ]);

        $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'user-password',
        ])->assertRedirect('/login')
            ->assertInvalid(['email']);

        $this->assertGuest();
    }

    public function test_login_rejects_non_string_email_input(): void
    {
        $this->from('/login')->post('/login', [
            'email' => ['not-an-email'],
            'password' => 'password123',
        ])->assertRedirect('/login')
            ->assertInvalid(['email']);

        $this->assertGuest();
    }

    public function test_admin_logout_invalidates_the_authenticated_session(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/login', [
            'email' => 'admin@jateng-hiv.test',
            'password' => 'password123',
        ])->assertRedirect(route('admin.hiv.index'));

        $this->post(route('admin.logout'))
            ->assertRedirect(route('hiv-jateng.index'));

        $this->assertGuest();
    }
}
