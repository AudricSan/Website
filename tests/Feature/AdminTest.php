<?php

namespace Tests\Feature;

use App\Support\ContentSections;
use App\Support\PortfolioData;
use Tests\TestCase;

class AdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'admin.user' => 'audric',
            'admin.password_hash' => password_hash('secret-test', PASSWORD_BCRYPT, ['cost' => 4]),
            'admin.credentials_file' => storage_path('framework/testing/admin-'.uniqid().'.json'),
        ]);
        $this->resetContent();
    }

    protected function tearDown(): void
    {
        $this->resetContent();

        parent::tearDown();
    }

    private function resetContent(): void
    {
        foreach (array_keys(ContentSections::all()) as $key) {
            PortfolioData::reset($key);
        }
    }

    private function logIn(): void
    {
        $this->withSession(['admin_authenticated' => true]);
    }

    public function test_admin_pages_redirect_guests_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/projects')->assertRedirect(route('admin.login'));
        $this->put('/admin/projects', ['items' => []])->assertRedirect(route('admin.login'));
    }

    public function test_login_page_is_not_indexable(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('noindex', false);
    }

    public function test_login_with_valid_credentials(): void
    {
        $this->post('/admin/login', ['user' => 'audric', 'password' => 'secret-test'])
            ->assertRedirect(route('admin.index'));

        $this->get('/admin')->assertOk();
    }

    public function test_login_with_wrong_password_is_refused(): void
    {
        $this->post('/admin/login', ['user' => 'audric', 'password' => 'mauvais'])
            ->assertSessionHasErrors('user');

        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_login_is_impossible_when_not_configured(): void
    {
        config(['admin.user' => null, 'admin.password_hash' => null]);

        $this->post('/admin/login', ['user' => '', 'password' => ''])->assertSessionHasErrors();
        $this->post('/admin/login', ['user' => 'audric', 'password' => 'secret-test'])->assertSessionHasErrors('user');
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_logout_ends_the_session(): void
    {
        $this->logIn();

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_unknown_section_returns_404(): void
    {
        $this->logIn();

        $this->get('/admin/inconnue')->assertNotFound();
    }

    public function test_editing_projects_updates_public_pages(): void
    {
        $this->logIn();

        $this->put('/admin/projects', ['items' => [
            ['name' => 'Nouveau site', 'url' => 'https://exemple.test', 'description' => 'Une description', 'description_en' => '', 'tech' => 'PHP, Laravel , '],
            ['name' => '', 'url' => '', 'description' => '', 'description_en' => '', 'tech' => ''],
        ]])->assertRedirect(route('admin.edit', 'projects'));

        $projects = PortfolioData::projects();
        $this->assertCount(1, $projects);
        $this->assertSame(['PHP', 'Laravel'], $projects[0]['tech']);

        $this->get('/projets')->assertOk()->assertSee('Nouveau site')->assertDontSee('Kanatraining');
        $this->get('/')->assertOk()->assertSee('Nouveau site');
    }

    public function test_required_fields_are_validated(): void
    {
        $this->logIn();

        $this->put('/admin/experiences', ['items' => [['role' => 'Dev', 'company' => '', 'period' => '', 'city' => '', 'description' => '']]])
            ->assertSessionHasErrors(['items.0.company', 'items.0.period']);

        $this->assertSame(PortfolioData::defaults('experiences'), PortfolioData::experiences());
    }

    public function test_edit_form_shows_current_values_and_reset_restores_defaults(): void
    {
        $this->logIn();

        $this->get('/admin/techStack')->assertOk()->assertSee('Laravel');

        $this->put('/admin/techStack', ['items' => [['name' => 'Rust', 'level' => 'Débutant', 'description' => '']]]);
        $this->get('/technologie')->assertSee('Rust');

        $this->delete('/admin/techStack')->assertRedirect(route('admin.edit', 'techStack'));
        $this->get('/technologie')->assertSee('Laravel')->assertDontSee('Rust');
    }

    public function test_script_in_content_is_escaped(): void
    {
        $this->logIn();

        $this->put('/admin/educations', ['items' => [['name' => '<script>alert(1)</script>', 'school' => 'X', 'city' => '', 'period' => '2020']]]);

        $this->get('/experience')->assertDontSee('<script>alert(1)</script>', false);
    }
}
