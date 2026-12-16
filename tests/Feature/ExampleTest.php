<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_home_redirects_to_catalogue(): void
    {
        $this->actingAs(User::factory()->create());
        $response = $this->get('/');

        $response->assertRedirectToRoute('films.index');
    }
}
