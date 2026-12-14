<?php

namespace Tests\Feature;

use App\Filament\Cms\Pages\SiteSettingsPage;
use App\Filament\Cms\Resources\LeadResource\Pages\EditLead;
use App\Models\Application;
use App\Models\Client;
use App\Models\Lead;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class WebsiteCmsTest extends TestCase
{
    use RefreshDatabase;

    private function cms(string $path = '/'): string
    {
        return 'http://'.config('domains.admin').$path;
    }

    private function quoteForm(array $override = []): array
    {
        return array_merge([
            'full_name' => 'Carlos Perez', 'phone' => '(754) 555-0147', 'email' => 'Carlos@Demo.test',
            'state' => 'FL', 'company' => 'Demo Trucking', 'type' => 'Commercial Truck',
            'fleet_size' => '2–4', 'coverages' => ['Liability', 'Physical Damage (PD)'], 'consent' => '1',
        ], $override);
    }

    public function test_quote_form_saves_a_lead_with_all_answers(): void
    {
        $this->post('/leads/quote', $this->quoteForm())->assertRedirect()->assertSessionHas('lead_ok');

        $lead = Lead::firstOrFail();
        $this->assertSame('quote', $lead->kind);
        $this->assertSame('Carlos Perez', $lead->name);
        $this->assertSame('new', $lead->status);
        $this->assertSame('2–4', $lead->details['fleet_size']);
        $this->assertSame(['Liability', 'Physical Damage (PD)'], $lead->details['coverages']);
    }

    public function test_consultation_form_does_not_require_an_email(): void
    {
        $this->post('/leads/consult', ['full_name' => 'Ana', 'phone' => '7545550000', 'consent' => '1', 'service' => 'USDOT Number'])
            ->assertSessionHasNoErrors();

        $this->assertSame('consult', Lead::firstOrFail()->kind);
    }

    public function test_form_requires_consent_and_contact_data(): void
    {
        $this->post('/leads/quote', $this->quoteForm(['consent' => null]))->assertSessionHasErrors('consent');
        $this->post('/leads/quote', $this->quoteForm(['phone' => '']))->assertSessionHasErrors('phone');
        $this->post('/leads/quote', $this->quoteForm(['email' => '']))->assertSessionHasErrors('email');
        $this->assertSame(0, Lead::count());
    }

    public function test_honeypot_silently_drops_bots(): void
    {
        $this->post('/leads/quote', $this->quoteForm(['website' => 'http://spam.test']))->assertSessionHas('lead_ok');
        $this->assertSame(0, Lead::count());
    }

    public function test_unknown_form_kind_is_404(): void
    {
        $this->post('/leads/other', $this->quoteForm())->assertNotFound();
    }

    public function test_new_lead_is_posted_to_the_configured_webhook(): void
    {
        Http::fake(['https://hooks.example.test/*' => Http::response(['ok' => true])]);
        SiteSetting::current()->update(['ghl_webhook_url' => 'https://hooks.example.test/abc']);

        $this->post('/leads/quote', $this->quoteForm());
        $this->app->terminate(); // ejecuta lo que se despacha "despues de responder"

        Http::assertSent(fn ($r) => $r->url() === 'https://hooks.example.test/abc'
            && $r['name'] === 'Carlos Perez' && $r['kind'] === 'quote' && $r['details']['fleet_size'] === '2–4');
        $this->assertNotNull(Lead::first()->ghl_sent_at);
    }

    public function test_a_failing_webhook_never_breaks_the_form(): void
    {
        Http::fake(['*' => Http::response('boom', 500)]);
        SiteSetting::current()->update(['ghl_webhook_url' => 'https://hooks.example.test/abc']);

        $this->post('/leads/quote', $this->quoteForm())->assertSessionHas('lead_ok');
        $this->app->terminate();
        $this->assertSame('HTTP 500', Lead::first()->ghl_error);
        $this->assertNull(Lead::first()->ghl_sent_at);
    }

    public function test_site_settings_drive_the_public_pages(): void
    {
        $this->get('/')->assertDontSee('tel:+17545550147');

        SiteSetting::current()->update([
            'phone' => '(754) 555-0147', 'promo_text' => 'Holiday special', 'instagram_url' => 'https://instagram.com/truckside',
        ]);

        $this->get('/')->assertSee('tel:+17545550147', false)->assertSee('(754) 555-0147')
            ->assertSee('Holiday special')->assertSee('https://instagram.com/truckside', false);
    }

    public function test_cms_requires_login_and_excludes_read_only_users(): void
    {
        $this->get($this->cms())->assertRedirect();

        $this->actingAs(User::factory()->create(['role' => 'viewer']))->get($this->cms())->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'agent']))->get($this->cms())->assertOk();
    }

    public function test_only_admins_edit_site_settings(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'agent']))->get($this->cms('/settings'))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get($this->cms('/settings'))->assertOk();

        Livewire::actingAs($admin)->test(SiteSettingsPage::class)
            ->fillForm(['phone' => '(305) 555-0100', 'email' => 'hello@trucksideinsurance.com'])
            ->call('save')->assertHasNoFormErrors();

        $this->assertSame('(305) 555-0100', SiteSetting::current()->phone);
    }

    public function test_inbox_lists_leads_for_staff(): void
    {
        Lead::create(['kind' => 'quote', 'name' => 'Carlos Perez', 'phone' => '7545550147']);

        $this->actingAs(User::factory()->create(['role' => 'agent']))
            ->get($this->cms('/leads'))->assertOk()->assertSee('Carlos Perez');
    }

    public function test_a_lead_becomes_a_client_and_an_application_without_retyping(): void
    {
        $agent = User::factory()->create(['role' => 'agent']);
        $lead = Lead::create(['kind' => 'quote', 'name' => 'Carlos Perez', 'company' => 'Demo Trucking', 'email' => 'carlos@demo.test', 'phone' => '(754) 555-0147']);

        Livewire::actingAs($agent)->test(EditLead::class, ['record' => $lead->getKey()])
            ->callAction('toQuote');

        $lead->refresh();
        $this->assertSame('converted', $lead->status);
        $this->assertSame('Demo Trucking', $lead->client->company_name);
        $application = Application::findOrFail($lead->application_id);
        $this->assertSame($lead->client_id, $application->client_id);
        $this->assertSame('carlos@demo.test', $application->email);
        $this->assertSame('(754) 555-0147', $application->phone_number);
    }

    public function test_converting_reuses_an_existing_client_with_the_same_phone(): void
    {
        $agent = User::factory()->create(['role' => 'admin']);
        $client = Client::create(['company_name' => 'Old Co', 'phone' => '754-555-0147']);
        $lead = Lead::create(['kind' => 'consult', 'name' => 'Carlos', 'phone' => '+1 (754) 555-0147']);

        Livewire::actingAs($agent)->test(EditLead::class, ['record' => $lead->getKey()])->callAction('toQuote');

        $this->assertSame(1, Client::count());
        $this->assertSame($client->id, $lead->fresh()->client_id);
    }
}
