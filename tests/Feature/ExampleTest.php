<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
       public function test_api_route_returns_successful_response(): void
    {
        $response = $this->getJson('/api/test');

        $response->assertOk();
    }
    
}
