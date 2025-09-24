<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShowControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_all_properties()
    {
        Property::factory()->count(5)->create();

        $response = $this->getJson('/api/property');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data');
    }

    public function test_returns_empty_properties_collection()
    {
        $response = $this->getJson('/api/property');

        $response->assertStatus(200)
            ->assertJsonCount(0, 'data');
    }
}