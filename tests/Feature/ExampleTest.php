<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_public_site_is_served_at_the_root(): void
    {
        $this->get('/')->assertOk()->assertSee('Truckside');
    }

    public function test_quotes_panel_redirects_guests_to_login(): void
    {
        $this->get('http://'.config('domains.cotizaciones').'/')->assertRedirect();
    }

    public function test_admin_domain_is_reserved_for_the_future_cms(): void
    {
        $this->get('http://'.config('domains.admin').'/')->assertOk()->assertSee('Coming soon');
    }

    public function test_the_public_site_defaults_to_english_and_can_switch_to_spanish(): void
    {
        $this->get('/')->assertSee('You&#039;re covered.', false);

        $this->get('/lang/es')->assertRedirect(route('web.home'));
        $this->get('/')->assertSee('Estás cubierto.')->assertSee('English');

        $this->get('/lang/en');
        $this->get('/')->assertSee('You&#039;re covered.', false);
    }

    public function test_unknown_locale_is_rejected(): void
    {
        $this->get('/lang/fr')->assertNotFound();
    }
}
