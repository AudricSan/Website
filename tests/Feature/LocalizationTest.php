<?php

namespace Tests\Feature;

use App\Mail\ContactMail;
use App\Support\PortfolioData;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    public function test_localized_home_pages_set_the_html_language(): void
    {
        $this->get('/')->assertOk()->assertSee('<html lang="fr">', false);
        $this->get('/en')->assertOk()->assertSee('<html lang="en">', false);
        $this->get('/ja')->assertOk()->assertSee('<html lang="ja">', false);
    }

    public function test_all_public_pages_exist_in_every_locale(): void
    {
        foreach (['', '/en', '/ja'] as $prefix) {
            foreach (['projets', 'technologie', 'experience', 'contact', 'apps', 'conditions', 'confidentialite', 'tokushoho'] as $page) {
                $this->get("{$prefix}/{$page}")->assertOk();
            }
        }
    }

    public function test_apps_page_lists_only_open_apps_and_links_the_legal_pages(): void
    {
        $this->get('/apps')
            ->assertSee('Kintai')
            ->assertDontSee('Kanatraining')
            ->assertSee(url('/conditions').'#remboursement', false)
            ->assertSee(url('/tokushoho'), false);

        $this->get('/ja/tokushoho')->assertSee('特定商取引法に基づく表記')->assertSee('請求があった場合には遅滞なく開示いたします');
    }

    public function test_home_page_declares_hreflang_alternates(): void
    {
        $this->get('/')
            ->assertSee('<link rel="alternate" hreflang="fr" href="'.url('/').'">', false)
            ->assertSee('<link rel="alternate" hreflang="en" href="'.url('/en').'">', false)
            ->assertSee('<link rel="alternate" hreflang="ja" href="'.url('/ja').'">', false)
            ->assertSee('<link rel="alternate" hreflang="x-default" href="'.url('/').'">', false);
    }

    public function test_navigation_links_stay_in_the_current_locale(): void
    {
        $this->get('/ja')->assertSee(url('/ja/projets'), false)->assertDontSee('href="'.url('/projets').'"', false);
        $this->get('/en')->assertSee(url('/en/contact'), false);
        $this->get('/projets')->assertSee('href="'.url('/contact').'"', false);
    }

    public function test_language_switcher_marks_the_active_locale(): void
    {
        $this->get('/en/projets')
            ->assertSee('hreflang="ja" lang="ja"', false)
            ->assertSee(url('/ja/projets'), false)
            ->assertSee('aria-current="true"', false);
    }

    public function test_content_uses_the_translation_of_the_current_locale_with_french_fallback(): void
    {
        $path = PortfolioData::path('projects');
        $original = is_file($path) ? file_get_contents($path) : null;

        try {
            PortfolioData::save('projects', [
                ['name' => 'Un', 'url' => 'https://a.test', 'description' => 'Français', 'description_ja' => '日本語'],
                ['name' => 'Deux', 'url' => 'https://b.test', 'description' => 'Français deux'],
            ]);

            App::setLocale('ja');
            $projects = PortfolioData::projects();
            $this->assertSame('日本語', $projects[0]['description']);
            $this->assertSame('Français deux', $projects[1]['description']);

            App::setLocale('fr');
            $this->assertSame('Français', PortfolioData::projects()[0]['description']);
        } finally {
            $original === null ? PortfolioData::reset('projects') : File::put($path, $original);
        }
    }

    public function test_contact_form_redirects_to_the_same_locale(): void
    {
        Mail::fake();

        $this->post('/en/contact', [
            'name' => 'Jane',
            'email' => 'jane@example.com',
            'subject' => 'Hello',
            'message' => 'Hi there',
        ])->assertRedirect(url('/en/contact'));

        Mail::assertSent(ContactMail::class);
    }

    public function test_pages_and_content_are_translated(): void
    {
        $this->get('/en')->assertOk()->assertSee('See my projects')->assertSee('This website')->assertDontSee('Voir les projets');
        $this->get('/ja')->assertOk()->assertSee('制作実績を見る')->assertSee('このサイト')->assertDontSee('Voir les projets');
        $this->get('/ja/experience')->assertOk()->assertSee('ファミリーマート')->assertSee('2024年 — 現在');
        $this->get('/')->assertOk()->assertSee('Voir les projets')->assertSee('Ce site');
    }
}
