<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChangeStatusControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_change_property_status_from_active_to_inactive()
    {
        $property = Property::factory()->create(['status' => 'active']);

        $response = $this->patchJson("/api/property/status/{$property->id}");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'status changed',
                'status' => 'inactive'
            ]);

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'status' => 'inactive'
        ]);
    }

    public function test_change_property_status_from_inactive_to_active()
    {
        $property = Property::factory()->create(['status' => 'inactive']);

        $response = $this->patchJson("/api/property/status/{$property->id}");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'status changed',
                'status' => 'active'
            ]);

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'status' => 'active'
        ]);
    }

    public function test_returns_404_for_not_existing_property()
    {
        $response = $this->patchJson('/api/property/status/999');

        $response->assertStatus(404);
    }
}