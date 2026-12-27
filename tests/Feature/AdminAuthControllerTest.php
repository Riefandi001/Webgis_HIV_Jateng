<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminAuthControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.turnstile.secret_key' => 'turnstile-test-secret']);
    }

    public function test_login_page_is_available_to_an_unauthed_verified_visitor(): void
    {
        $this->withSession(['turnstile_verified' => true])
            ->get('/login')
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

        $this->fakeSuccessfulTurnstile();

        $this->withSession(['turnstile_verified' => true])->post('/login', [
            'email' => 'admin@jateng-hiv.test',
            'password' => 'password123',
            'cf-turnstile-response' => 'valid-token',
        ])->assertRedirect(route('admin.hiv.index'));

        $this->assertAuthenticatedAs($admin);
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify'
            && $request['response'] === 'valid-token');
    }

    public function test_non_admin_account_cannot_log_in_to_the_admin_portal(): void
    {
        $user = User::factory()->create([
            'email' => 'public-user@example.test',
            'password' => 'user-password',
        ]);

        $this->fakeSuccessfulTurnstile();

        $this->withSession(['turnstile_verified' => true])->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'user-password',
            'cf-turnstile-response' => 'valid-token',
        ])->assertRedirect('/login')
            ->assertInvalid(['email']);

        $this->assertGuest();
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify');
    }

    public function test_login_rejects_non_string_email_input(): void
    {
        $this->withSession(['turnstile_verified' => true])->from('/login')->post('/login', [
            'email' => ['not-an-email'],
            'password' => 'password123',
        ])->assertRedirect('/login')
            ->assertInvalid(['email']);

        $this->assertGuest();
    }

    public function test_admin_logout_invalidates_the_authenticated_session(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->fakeSuccessfulTurnstile();

        $this->withSession(['turnstile_verified' => true])->post('/login', [
            'email' => 'admin@jateng-hiv.test',
            'password' => 'password123',
            'cf-turnstile-response' => 'valid-token',
        ])->assertRedirect(route('admin.hiv.index'));

        $this->post(route('admin.logout'))
            ->assertRedirect(route('hiv-jateng.index'));

        $this->assertGuest();
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify');
    }

    public function test_failed_login_turnstile_keeps_the_email_input(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['invalid-input-response'],
            ]),
        ]);

        $this->withSession(['turnstile_verified' => true])
            ->from('/login')
            ->post('/login', [
                'email' => 'admin@jateng-hiv.test',
                'password' => 'password123',
                'cf-turnstile-response' => 'invalid-token',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors([
                'turnstile' => 'Verifikasi keamanan gagal. Silakan ulangi.',
            ])
            ->assertSessionHas('_old_input.email', 'admin@jateng-hiv.test');

        $this->assertGuest();

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify');
    }

    private function fakeSuccessfulTurnstile(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true]),
        ]);
    }
}
