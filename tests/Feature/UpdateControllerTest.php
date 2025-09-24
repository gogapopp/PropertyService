<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UpdateControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_update_property_fields()
    {
        $property = Property::factory()->create([
            'property_type' => 'apartment',
            'price' => 1000000,
            'currency' => 'RUB'
        ]);

        $updateData = [
            'property_type' => 'land',
            'price' => 2000000,
            'currency' => 'USD'
        ];

        $response = $this->postJson("/api/property/{$property->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson(['message' => 'property updated'])
            ->assertJsonStructure(['data']);

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'property_type' => 'land',
            'price' => 2000000,
            'currency' => 'USD'
        ]);
    }

    public function test_update_property_with_images()
    {
        $property = Property::factory()->create();

        $image1 = UploadedFile::fake()->image('photo1.jpg', 800, 600);
        $image2 = UploadedFile::fake()->image('photo2.jpg', 1000, 800);

        $updateData = [
            'images' => [$image1, $image2]
        ];

        $response = $this->postJson("/api/property/{$property->id}", $updateData);

        $response->assertStatus(200);

        $property->refresh();

        $this->assertNotEmpty($property->original_images);
        $this->assertCount(2, $property->original_images);
    }

    public function test_update_property_with_new_watermark()
    {
        $property = Property::factory()->create();

        $image = UploadedFile::fake()->image('photo.jpg', 800, 600);
        $watermark = UploadedFile::fake()->image('logo.png', 50, 50);

        $updateData = [
            'images' => [$image],
            'watermark' => $watermark,
            'watermark_position' => 'top-left'
        ];

        $response = $this->postJson("/api/property/{$property->id}", $updateData);

        $response->assertStatus(200);

        $property->refresh();

        $this->assertNotNull($property->watermark_path);
        $this->assertEquals('top-left', $property->watermark_position);
        $this->assertNotEmpty($property->watermarked_images);
    }

    public function test_update_area_field_property()
    {
        $property = Property::factory()->create([
            'area' => 75,
            'address' => 'Test Address'
        ]);

        $updateData = [
            'area' => 100
        ];

        $response = $this->postJson("/api/property/{$property->id}", $updateData);

        $response->assertStatus(200);

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'area' => 100,
            'address' => 'Test Address' 
        ]);
    }

    public function test_returns_404_for_property()
    {
        $updateData = [
            'property_type' => 'house'
        ];

        $response = $this->postJson('/api/property/123', $updateData);

        $response->assertStatus(404);
    }

    public function test_validation_invalid_data()
    {
        $property = Property::factory()->create();

        $updateData = [
            'property_type' => 'invalid_type',
            'currency' => 'invalid_currency',
            'price' => -1000
        ];

        $response = $this->postJson("/api/property/{$property->id}", $updateData);

        $response->assertStatus(400)
            ->assertJsonValidationErrors([
                'property_type',
                'price',
                'currency'
            ]);
    }

    public function test_update_returns_updated_property_data()
    {
        $property = Property::factory()->create([
            'property_type' => 'apartment',
            'price' => 1000000
        ]);

        $updateData = [
            'property_type' => 'house',
            'price' => 1500000
        ];

        $response = $this->postJson("/api/property/{$property->id}", $updateData);

        $response->assertStatus(200)
            ->assertJsonPath('data.property_type', 'house')
            ->assertJsonPath('data.price', 1500000);
    }
}