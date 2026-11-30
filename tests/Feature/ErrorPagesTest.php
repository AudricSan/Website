<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    /**
     * @var array<int, array{code:int, title:string, mascot:string}>
     */
    private array $errorPages = [
        ['code' => 403, 'title' => 'Accès interdit', 'mascot' => '/images/mascot/errors/http-403.svg'],
        ['code' => 404, 'title' => 'Page introuvable', 'mascot' => '/images/mascot/errors/http-404.svg'],
        ['code' => 419, 'title' => 'Page expirée', 'mascot' => '/images/mascot/errors/http-419.svg'],
        ['code' => 429, 'title' => 'Trop de requêtes', 'mascot' => '/images/mascot/errors/http-429.svg'],
        ['code' => 500, 'title' => 'Erreur serveur', 'mascot' => '/images/mascot/errors/http-500.svg'],
        ['code' => 503, 'title' => 'Service indisponible', 'mascot' => '/images/mascot/errors/http-503.svg'],
    ];

    /**
     * Register temporary routes that render each custom error view with its status.
     */
    protected function setUp(): void
    {
        parent::setUp();

        foreach ($this->errorPages as $page) {
            Route::get('/__error/'.$page['code'], fn () => response()->view('errors.'.$page['code'], [], $page['code']));
        }
    }

    /**
     * Every error page keeps the global layout, its mascot and a way back home.
     */
    public function test_each_error_page_renders_with_its_mascot(): void
    {
        foreach ($this->errorPages as $page) {
            $response = $this->get('/__error/'.$page['code']);

            $response->assertStatus($page['code'])
                ->assertSee($page['title'], true)
                ->assertSee($page['mascot'])
                ->assertSee('Retour à l’accueil', true)
                ->assertSee('Navigation principale', true);
        }
    }

    /**
     * Laravel resolves a real missing URL to the custom 404 view.
     */
    public function test_missing_url_uses_custom_404_view(): void
    {
        $this->get('/__aucune-page-ici')
            ->assertStatus(404)
            ->assertSee('Page introuvable', true)
            ->assertSee('/images/mascot/errors/http-404.svg');
    }

    /**
     * The maintenance view is self-contained and can be used with `down --view`.
     */
    public function test_maintenance_page_renders(): void
    {
        Route::get('/__maintenance', fn () => response()->view('maintenance')->setStatusCode(503));

        $this->get('/__maintenance')
            ->assertStatus(503)
            ->assertSee('Petite pause', true)
            ->assertSee('/images/mascot/errors/maintenance.svg');
    }

    /**
     * Validation errors are announced and linked to their fields.
     */
    public function test_contact_validation_errors_are_accessible(): void
    {
        $this->from('/contact')->post('/contact', [])->assertRedirect('/contact');

        $this->get('/contact')
            ->assertSee('id="form-errors"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('id="name-error"', false)
            ->assertSee('role="alert"', false);
    }
}
