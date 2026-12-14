<?php

namespace Tests\Feature;

use App\Http\Controllers\Web\HomeController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_public_page_is_served(): void
    {
        foreach (array_keys(HomeController::PAGES) as $page) {
            $this->get($page === '/' ? '/' : '/'.$page)->assertOk()->assertSee('Truckside');
        }
    }

    public function test_unknown_public_page_is_404(): void
    {
        $this->get('/nope')->assertNotFound();
    }

    public function test_public_pages_do_not_publish_foreign_phone_numbers(): void
    {
        $html = '';
        foreach (['/', '/help-support', '/get-quote', '/about-us'] as $path) {
            $html .= $this->get($path)->getContent();
        }

        $this->assertStringNotContainsString('290-0308', $html);
        $this->assertStringNotContainsString('332-1286', $html);
        $this->assertStringNotContainsString('19315758355', $html);
        $this->assertStringNotContainsString('support@truckside.com', $html);
        $this->assertStringContainsString('info@trucksideinsurance.com', $html);
    }

    public function test_quotes_panel_redirects_guests_to_login(): void
    {
        $this->get('http://'.config('domains.cotizaciones').'/')->assertRedirect();
    }

    public function test_admin_domain_is_the_website_cms_and_needs_login(): void
    {
        $this->get('http://'.config('domains.admin').'/')->assertRedirect();
    }

    public function test_every_page_has_the_responsive_menu_and_versioned_assets(): void
    {
        foreach (array_keys(HomeController::PAGES) as $page) {
            $this->get($page === '/' ? '/' : '/'.$page)
                ->assertSee('class="nav-toggle"', false)
                ->assertSee('id="site-menu"', false)
                ->assertSee('/assets/site/css/styles.css?v=', false);
        }
    }
}
