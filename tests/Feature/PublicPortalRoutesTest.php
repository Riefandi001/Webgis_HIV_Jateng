<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPortalRoutesTest extends TestCase
{
    public function test_login_and_admin_pages_are_not_found(): void
    {
        $this->get('/login')->assertNotFound();
        $this->get('/admin')->assertNotFound();
    }

    public function test_logout_route_is_not_found(): void
    {
        $this->post('/logout')->assertNotFound();
    }
}
