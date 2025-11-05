<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BasicApiTest extends TestCase
{
    use RefreshDatabase;

    public function testApiRootReturnsNotFound(): void
    {
        $response = $this->getJson('/api');
        $response->assertStatus(404);
    }
}