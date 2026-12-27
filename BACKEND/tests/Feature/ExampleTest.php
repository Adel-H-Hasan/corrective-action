<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_home_page_redirects_to_the_frontend(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('http://127.0.0.1:5173');
    }
}
