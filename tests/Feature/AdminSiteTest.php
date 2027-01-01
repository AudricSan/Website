<?php

namespace Tests\Feature;

use App\Support\ContentSections;
use App\Support\PortfolioData;
use Tests\TestCase;

class AdminSiteTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->resetContent();
    }

    protected function tearDown(): void
    {
        $this->resetContent();

        parent::tearDown();
    }

    private function resetContent(): void
    {
        foreach ([...array_keys(ContentSections::all()), 'site', 'texts'] as $key) {
            PortfolioData::reset($key);
        }
    }

    private function logIn(): void
    {
        $this->withSession(['admin_authenticated' => true]);
    }

    /**
     * Les coordonnées sont lues au démarrage : on redémarre l'application après l'enregistrement.
     */
    private function restartApplication(): void
    {
        $this->refreshApplication();
    }

    public function test_new_admin_pages_redirect_guests_to_login(): void
    {
        foreach (['/admin/coordonnees', '/admin/textes', '/admin/apps'] as $path) {
            $this->get($path)->assertRedirect(route('admin.login'));
        }
    }

    public function test_contact_email_is_editable_and_reset(): void
    {
        $this->logIn();
        $this->get('/admin/coordonnees')->assertOk()->assertSee('audricrosier@gmail.com');

        $this->put('/admin/coordonnees', ['email' => 'nouveau@example.com', 'profiles' => ['LinkedIn' => '', 'GitHub' => 'https://github.com/x']])
            ->assertRedirect(route('admin.site'));

        $this->restartApplication();
        $this->get('/contact')->assertSee('nouveau@example.com')->assertDontSee('audricrosier@gmail.com')->assertDontSee('linkedin.com/in');
        $this->get('/ja/contact')->assertSee('nouveau@example.com')->assertSee('https://github.com/x');

        $this->logIn();
        $this->delete('/admin/coordonnees')->assertRedirect(route('admin.site'));

        $this->restartApplication();
        $this->get('/contact')->assertSee('audricrosier@gmail.com')->assertDontSee('nouveau@example.com');
    }

    public function test_invalid_contact_details_are_refused(): void
    {
        $this->logIn();

        $this->put('/admin/coordonnees', ['email' => 'pas-un-email', 'profiles' => ['GitHub' => 'pas une url']])
            ->assertSessionHasErrors(['email', 'profiles.GitHub']);
    }

    public function test_apps_page_shows_visible_apps_with_their_prices_and_hides_the_others(): void
    {
        $this->logIn();

        $this->put('/admin/apps', ['items' => [
            ['name' => 'Alpha', 'url' => 'https://example.com', 'description' => 'Visible', 'base_price' => '9 ¥', 'option_price' => '', 'visible' => '1'],
            ['name' => 'Beta', 'url' => 'https://example.com', 'description' => 'Cachée', 'base_price' => '', 'option_price' => '', 'visible' => '0'],
        ]])->assertSessionHasNoErrors();

        $this->get('/apps')->assertSee('Alpha')->assertSee('9 ¥')->assertDontSee('Beta')->assertDontSee('Options payantes');
        $this->get('/admin/apps')->assertOk()->assertSee('checked', false);
    }

    public function test_apps_defaults_show_kintai_only(): void
    {
        $this->get('/en/apps')->assertSee('Kintai')->assertSee('Free')->assertSee('Price coming soon')->assertDontSee('Kanatraining');
    }

    public function test_text_overrides_apply_without_breaking_other_translations(): void
    {
        $this->logIn();
        $this->get('/admin/textes')->assertOk()->assertSee('Attention');

        $keys = array_keys(json_decode((string) file_get_contents(lang_path('en.json')), true));
        $slot = fn (string $key): int => (int) array_search($key, $keys, true);

        $this->put('/admin/textes', ['texts' => [
            'en' => [$slot('Version de base') => 'Starter plan', $slot('Carte bancaire, via Stripe.') => 'Card only.'],
            'fr' => [$slot('Version de base') => 'Formule de départ'],
        ]])->assertRedirect(route('admin.texts'));

        $this->restartApplication();
        $this->get('/en/apps')->assertSee('Starter plan')->assertSee('Paid options')->assertDontSee('Basic version');
        $this->get('/en/tokushoho')->assertSee('Card only.');
        $this->get('/apps')->assertSee('Formule de départ');

        $stored = json_decode((string) file_get_contents(PortfolioData::path('texts')), true);
        $this->assertEqualsCanonicalizing(['fr', 'en'], array_keys($stored));

        $this->logIn();
        $this->delete('/admin/textes')->assertRedirect(route('admin.texts'));

        $this->restartApplication();
        $this->get('/en/apps')->assertSee('Basic version')->assertDontSee('Starter plan');
    }
}
