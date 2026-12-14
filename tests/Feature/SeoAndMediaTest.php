<?php

namespace Tests\Feature;

use App\Filament\Cms\Pages\MediaPage;
use App\Http\Controllers\Web\HomeController;
use App\Models\SiteMedia;
use App\Models\User;
use App\Support\SiteMediaSlots;
use App\Support\SiteText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SeoAndMediaTest extends TestCase
{
    use RefreshDatabase;

    private function pages(): array
    {
        return ['index' => '/', 'about-us' => '/about-us', 'services' => '/services', 'truck-services' => '/truck-services',
            'help-support' => '/help-support', 'get-quote' => '/get-quote', 'privacy-policy' => '/privacy-policy',
            'terms-and-conditions' => '/terms-and-conditions'];
    }

    public function test_every_page_has_its_own_title_and_description_in_both_languages(): void
    {
        $titles = [];
        foreach ($this->pages() as $key => $path) {
            foreach (['en', 'es'] as $locale) {
                $this->assertArrayHasKey("seo.$key-title", SiteText::file($locale));
                $this->assertArrayHasKey("seo.$key-description", SiteText::file($locale));
                $this->assertLessThanOrEqual(165, mb_strlen(SiteText::file($locale)["seo.$key-description"]), "$key $locale description too long");
            }
            $titles[] = SiteText::file('en')["seo.$key-title"];
        }
        $this->assertCount(count(array_unique($titles)), $titles, 'Duplicate page titles');
        $this->assertSame(count(HomeController::PAGES), count($this->pages()));
    }

    public function test_the_head_carries_title_description_canonical_and_social_tags(): void
    {
        $html = $this->get('/about-us')->getContent();

        $this->assertStringContainsString('<title>About Truckside | Trucking Insurance Advisors</title>', $html);
        $this->assertStringContainsString('name="description" content="Meet the licensed advisors', $html);
        $this->assertStringContainsString('<link rel="canonical" href="'.rtrim(config('app.url'), '/').'/about-us">', $html);
        $this->assertStringContainsString('property="og:image" content="http', $html);
        $this->assertStringContainsString('name="twitter:card"', $html);
    }

    public function test_the_head_follows_the_visitors_language(): void
    {
        $this->get('/lang/es');

        $html = $this->get('/get-quote')->getContent();
        $this->assertStringContainsString('<title>Cotización gratis de seguro para camiones comerciales | Truckside</title>', $html);
        $this->assertStringContainsString('property="og:locale" content="es_US"', $html);
    }

    public function test_robots_and_sitemap(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Allow: /')->assertSee('Sitemap: ');

        $sitemap = $this->get('/sitemap.xml')->assertOk()->getContent();
        foreach (HomeController::PAGES as $page => $view) {
            $this->assertStringContainsString($page === '/' ? config('app.url').'</loc>' : '/'.$page.'</loc>', rtrim($sitemap) ? $sitemap : '');
        }

        // Los paneles internos nunca se indexan.
        foreach (['admin', 'cotizaciones'] as $host) {
            $this->get('http://'.config('domains.'.$host).'/robots.txt')->assertOk()->assertSee('Disallow: /')->assertDontSee('Allow:');
        }
    }

    public function test_default_media_is_used_until_something_is_uploaded(): void
    {
        $this->assertSame('/assets/site/videos/hero-home.mp4', site_media('hero-home'));
        $this->get('/')->assertSee('/assets/site/videos/hero-home.mp4', false);
    }

    public function test_an_uploaded_file_replaces_the_default_and_a_missing_file_falls_back(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('site-media/new.jpg', 'x');
        SiteMedia::create(['slot' => 'home-trust-trucker', 'path' => 'site-media/new.jpg']);

        $this->assertSame('/storage/site-media/new.jpg', site_media('home-trust-trucker'));
        $this->get('/')->assertSee('/storage/site-media/new.jpg', false);

        Storage::disk('public')->delete('site-media/new.jpg');
        $this->assertSame('/assets/site/images/home-trust-trucker.jpg', site_media('home-trust-trucker'));
    }

    public function test_every_default_file_exists_and_every_asset_in_the_views_has_a_slot(): void
    {
        foreach (SiteMediaSlots::all() as $slot => [, $default]) {
            $this->assertFileExists(public_path($default), "Missing default for $slot");
        }

        foreach (glob(resource_path('views/site/*.blade.php')) as $file) {
            $this->assertDoesNotMatchRegularExpression('#/assets/site/(images|videos)/#', file_get_contents($file), basename($file).' still hardcodes a media path');
        }
    }

    public function test_media_is_only_editable_by_admins(): void
    {
        $url = 'http://'.config('domains.admin').'/media';

        $this->actingAs(User::factory()->create(['role' => 'agent']))->get($url)->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get($url)->assertOk()->assertSee('Home hero video');
    }

    public function test_uploading_replaces_the_file_and_removing_it_restores_the_original(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $field = MediaPage::field('home-trust-trucker');

        $page = Livewire::actingAs($admin)->test(MediaPage::class)
            ->fillForm([$field => UploadedFile::fake()->image('photo.jpg', 800, 600)])
            ->call('save');

        $row = SiteMedia::where('slot', 'home-trust-trucker')->firstOrFail();
        Storage::disk('public')->assertExists($row->path);
        $this->assertSame($admin->id, $row->updated_by);
        $this->get('/')->assertSee('/storage/'.$row->path, false);

        $page->fillForm([$field => []])->call('save');
        $this->assertSame(0, SiteMedia::count());
        Storage::disk('public')->assertMissing($row->path);
        $this->assertSame('/assets/site/images/home-trust-trucker.jpg', site_media('home-trust-trucker'));
    }

    public function test_the_page_texts_editor_exposes_the_seo_group(): void
    {
        $this->assertArrayHasKey('seo', SiteText::groups());
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get('http://'.config('domains.admin').'/texts')->assertOk();
    }
}
