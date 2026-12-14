<?php

namespace Tests\Feature;

use App\Filament\Cms\Pages\PageTextsPage;
use App\Models\PageText;
use App\Models\User;
use App\Support\SiteText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SiteTextsTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_text_used_in_the_views_exists_in_english_and_spanish(): void
    {
        $en = SiteText::file('en');
        $es = SiteText::file('es');
        $used = [];

        foreach (glob(resource_path('views/site/*.blade.php')) as $file) {
            preg_match_all("/st(?:_plain)?\('([a-z0-9.\-]+)'\)/", file_get_contents($file), $m);
            $used = array_merge($used, $m[1]);
        }

        $this->assertNotEmpty($used);
        $this->assertSame([], array_values(array_diff($used, array_keys($en))), 'Keys used in views but missing in lang/en/site.php');
        $this->assertSame([], array_values(array_diff(array_keys($en), array_keys($es))), 'English keys without a Spanish translation');
    }

    public function test_the_site_is_english_by_default_and_switches_to_spanish(): void
    {
        $this->get('/')->assertSee('Smarter Coverage. Better Protection.')->assertSee('Español');

        $this->get('/lang/es')->assertRedirect();
        $this->get('/')->assertSee('Mejor cobertura. Mejor protección.')->assertSee('English')
            ->assertSee('<html lang="es">', false);
        $this->get('/get-quote')->assertSee('Nombre completo');

        $this->get('/lang/en');
        $this->get('/')->assertSee('Smarter Coverage. Better Protection.');
    }

    public function test_unknown_language_is_rejected(): void
    {
        $this->get('/lang/fr')->assertNotFound();
    }

    public function test_the_language_choice_applies_to_form_messages_too(): void
    {
        $this->get('/lang/es');
        $this->post('/leads/quote', ['full_name' => 'A', 'phone' => '1', 'email' => 'a@b.test'])
            ->assertSessionHasErrors(['consent' => 'Autoriza a Truckside a contactarte para que podamos dar seguimiento.']);
    }

    public function test_an_edited_text_overrides_the_default_in_its_own_language_only(): void
    {
        PageText::create(['key' => 'home.hero-word-trucks', 'locale' => 'en', 'value' => 'Rigs']);
        $this->get('/')->assertSee('Rigs');

        $this->get('/lang/es');
        $this->get('/')->assertDontSee('>Rigs<', false)->assertSee('Camiones');
    }

    public function test_texts_are_only_editable_by_admins(): void
    {
        $url = 'http://'.config('domains.admin').'/texts';

        $this->actingAs(User::factory()->create(['role' => 'agent']))->get($url)->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get($url)->assertOk()->assertSee('home.hero-word-trucks');
    }

    public function test_saving_creates_overrides_and_restoring_the_original_removes_them(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $keys = SiteText::groups()['home'];
        $i = array_search('home.hero-word-trucks', $keys, true);

        $page = Livewire::actingAs($admin)->test(PageTextsPage::class);
        $page->set('data.en_'.$i, 'Rigs')->set('data.es_'.$i, 'Tractocamiones <script>alert(1)</script>')->call('save');

        $this->assertSame('Rigs', PageText::where(['key' => 'home.hero-word-trucks', 'locale' => 'en'])->value('value'));
        $this->assertSame('Tractocamiones alert(1)', PageText::where(['key' => 'home.hero-word-trucks', 'locale' => 'es'])->value('value'));
        $this->assertSame($admin->id, PageText::where('key', 'home.hero-word-trucks')->first()->updated_by);
        $this->get('/')->assertSee('Rigs');

        // Vaciar o devolver el texto original elimina la edicion.
        $page->set('data.en_'.$i, '')->set('data.es_'.$i, SiteText::file('es')['home.hero-word-trucks'])->call('save');
        $this->assertSame(0, PageText::count());
        $this->get('/')->assertDontSee('>Rigs<', false);
    }

    public function test_switching_page_loads_that_pages_texts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($admin)->test(PageTextsPage::class)
            ->set('data.group', 'privacy')->call('loadGroup', 'privacy')
            ->assertSet('data.en_1', SiteText::file('en')[SiteText::groups()['privacy'][1]]);
    }

    public function test_sanitize_keeps_simple_formatting_and_drops_dangerous_markup(): void
    {
        $this->assertSame('<strong>Hi</strong><br>there', SiteText::sanitize('<strong>Hi</strong><br>there'));
        $this->assertSame('x', SiteText::sanitize('<img src=x onerror=alert(1)>x'));
        $this->assertStringNotContainsString('onclick', SiteText::sanitize('<span onclick="a()">x</span>'));
    }
}
