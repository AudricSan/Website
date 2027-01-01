<?php

namespace Tests\Feature;

use Tests\TestCase;

class ContactTest extends TestCase
{
    /**
     * The contact page displays the contact form.
     */
    public function test_contact_page_loads(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
    }

    /**
     * Public pages expose structured data and profiles, but no phone number.
     */
    public function test_pages_expose_person_data_without_phone(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('"@type":"Person"', false)
            ->assertSee('"sameAs":["https://www.linkedin.com/in/audricrosier/"', false)
            ->assertDontSee('tel:', false);

        $this->get('/projets')->assertOk()->assertSee('Voir le code');
    }

    /**
     * The contact form requires valid input.
     */
    public function test_contact_submission_requires_valid_input(): void
    {
        $response = $this->from('/contact')->post('/contact', []);

        $response->assertRedirect('/contact');
        $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }
}
