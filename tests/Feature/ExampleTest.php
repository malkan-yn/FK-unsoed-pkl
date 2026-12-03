<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic test example.
     */
    public function test_the_application_renders_the_editorial_homepage(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Find Your Space.');
    }
}
