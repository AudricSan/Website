<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class WelcomeTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * The welcome page displays the featured projects and the tech stack.
     */
    public function test_welcome_page_displays_content(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertViewHas('featuredProjects')
            ->assertViewHas('techStack');
    }
}
