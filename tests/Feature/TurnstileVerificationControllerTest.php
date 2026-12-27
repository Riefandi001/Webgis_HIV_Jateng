<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TurnstileVerificationControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.turnstile.site_key' => 'turnstile-site-key-for-tests',
            'services.turnstile.secret_key' => 'turnstile-test-secret',
        ]);
    }

    public function test_unverified_visitors_are_redirected_to_verification_with_intended_destination(): void
    {
        $this->get('/analisis?tahun=2026')
            ->assertRedirect(route('turnstile.show'))
            ->assertSessionHas('url.intended', url('/analisis?tahun=2026'));
    }

    public function test_verification_routes_do_not_redirect_in_a_loop_when_the_token_is_empty(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true]),
        ]);

        $this->get('/verifikasi')
            ->assertOk()
            ->assertViewIs('turnstile.verify')
            ->assertSee('data-sitekey="turnstile-site-key-for-tests"', false)
            ->assertSee('https://challenges.cloudflare.com/turnstile/v0/api.js', false);

        $this->from('/verifikasi')->post('/verifikasi')
            ->assertRedirect('/verifikasi')
            ->assertSessionHasErrors([
                'cf-turnstile-response' => 'Silakan selesaikan verifikasi keamanan terlebih dahulu.',
            ]);

        Http::assertNothingSent();
    }

    public function test_unverified_json_requests_receive_a_forbidden_response(): void
    {
        $this->getJson('/api/hiv-jateng')
            ->assertForbidden()
            ->assertJsonPath('message', 'Silakan selesaikan verifikasi keamanan terlebih dahulu.');
    }

    public function test_successful_verification_redirects_to_the_intended_destination_and_sends_visitor_ip(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true]),
        ]);

        $this->get('/analisis?tahun=2026')
            ->assertRedirect(route('turnstile.show'));

        $this->post('/verifikasi', [
            'cf-turnstile-response' => 'valid-token',
        ])
            ->assertRedirect(url('/analisis?tahun=2026'))
            ->assertSessionHas('turnstile_verified', true);

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify'
            && $request['secret'] === 'turnstile-test-secret'
            && $request['response'] === 'valid-token'
            && $request['remoteip'] === '127.0.0.1');
    }

    public function test_verification_falls_back_to_the_public_map_when_no_destination_is_intended(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true]),
        ]);

        $this->post('/verifikasi', [
            'cf-turnstile-response' => 'valid-token',
        ])->assertRedirect(route('hiv-jateng.index'));

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify');
    }

    public function test_failed_siteverify_response_returns_an_indonesian_error(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['invalid-input-response'],
            ]),
        ]);

        $this->from('/verifikasi')->post('/verifikasi', [
            'cf-turnstile-response' => 'invalid-token',
        ])
            ->assertRedirect('/verifikasi')
            ->assertSessionHasErrors([
                'cf-turnstile-response' => 'Verifikasi keamanan gagal. Silakan ulangi.',
            ]);

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify');
    }

    public function test_expired_siteverify_token_returns_an_expiration_error(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['timeout-or-duplicate'],
            ]),
        ]);

        $this->from('/verifikasi')->post('/verifikasi', [
            'cf-turnstile-response' => 'expired-token',
        ])
            ->assertRedirect('/verifikasi')
            ->assertSessionHasErrors([
                'cf-turnstile-response' => 'Token verifikasi telah kedaluwarsa atau sudah digunakan. Silakan ulangi.',
            ]);

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify');
    }

    public function test_connection_failure_returns_an_indonesian_error(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::failedConnection(),
        ]);

        $this->from('/verifikasi')->post('/verifikasi', [
            'cf-turnstile-response' => 'valid-token',
        ])
            ->assertRedirect('/verifikasi')
            ->assertSessionHasErrors([
                'cf-turnstile-response' => 'Tidak dapat terhubung ke server verifikasi Cloudflare. Periksa koneksi internet atau konfigurasi SSL PHP.',
            ]);

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify');
    }

    public function test_missing_secret_configuration_fails_without_sending_an_http_request(): void
    {
        config(['services.turnstile.secret_key' => null]);

        Http::preventStrayRequests();
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true]),
        ]);

        $this->from('/verifikasi')->post('/verifikasi', [
            'cf-turnstile-response' => 'valid-token',
        ])
            ->assertRedirect('/verifikasi')
            ->assertSessionHasErrors([
                'cf-turnstile-response' => 'Konfigurasi verifikasi keamanan belum tersedia. Silakan hubungi administrator.',
            ]);

        Http::assertNothingSent();
    }
}
