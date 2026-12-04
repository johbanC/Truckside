<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_public_site_is_served_at_the_root(): void
    {
        $this->get('/')->assertOk()->assertSee('Truckside');
    }

    public function test_admin_domain_redirects_guests_to_login(): void
    {
        $this->get('http://'.config('domains.admin').'/')->assertRedirect();
    }
}
