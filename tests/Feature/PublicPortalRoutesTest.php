<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_public_and_admin_dashboard_requires_authentication(): void
    {
        $this->get('/login')->assertRedirect(route('turnstile.show'));
        $this->withSession(['turnstile_verified' => true])
            ->get('/login')
            ->assertOk()
            ->assertSee('Login Admin');
        $this->get('/admin/hiv')->assertRedirect(route('login'));
        $this->get('/admin')->assertNotFound();
    }

    public function test_public_pages_and_downloads_remain_accessible_without_login(): void
    {
        $this->withSession(['turnstile_verified' => true])
            ->get('/')
            ->assertOk()
            ->assertSee('Login Admin');
        $this->get('/legacy')->assertOk();
        $this->get('/api/hiv-jateng?tahun=2026')->assertOk();
        $this->get('/unduh/hiv-jateng.csv?tahun=2026')->assertOk();
        $this->get('/unduh/hiv-jateng.xls?tahun=2026')->assertOk();
    }

    public function test_logout_route_is_not_found(): void
    {
        $this->post('/logout')->assertNotFound();
    }
}
