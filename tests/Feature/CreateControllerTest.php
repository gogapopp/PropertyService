<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CreateControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_create_property_with_required_data()
    {
        $data = [
            'property_type' => 'apartment',
            'deal_type' => 'sale',
            'price' => 1000000,
            'currency' => 'RUB',
            'area' => 75,
            'address' => 'Test Address',
            'latitude' => 55.7,
            'longitude' => 37.6
        ];

        $response = $this->postJson('/api/property', $data);

        $response->assertStatus(201)
            ->assertJson(['message' => 'created']);

        $this->assertDatabaseHas('properties', [
            'property_type' => 'apartment',
            'deal_type' => 'sale',
            'price' => 1000000,
            'currency' => 'RUB',
            'area' => 75,
            'address' => 'Test Address'
        ]);
    }

    public function test_create_property_with_images()
    {
        $image1 = UploadedFile::fake()->image('photo1.jpg', 800, 600);
        $image2 = UploadedFile::fake()->image('photo2.jpg', 1000, 800);

        $data = [
            'property_type' => 'house',
            'deal_type' => 'rent',
            'price' => 50000,
            'currency' => 'RUB',
            'area' => 120,
            'address' => 'Test Address',
            'latitude' => 55.7,
            'longitude' => 37.6,
            'images' => [$image1, $image2]
        ];

        $response = $this->postJson('/api/property', $data);

        $response->assertStatus(201);

        $property = Property::first();
        
        $this->assertNotEmpty($property->original_images);
        $this->assertCount(2, $property->original_images);
    }

    public function test_create_property_with_watermark()
    {
        $image = UploadedFile::fake()->image('photo.jpg', 800, 800);
        $watermark = UploadedFile::fake()->image('logo.png', 100, 100);

        $data = [
            'property_type' => 'apartment',
            'deal_type' => 'sale',
            'price' => 2000000,
            'currency' => 'RUB',
            'area' => 85,
            'address' => 'Test Address',
            'latitude' => 55.7,
            'longitude' => 37.6,
            'images' => [$image],
            'watermark' => $watermark,
            'watermark_position' => 'bottom-right'
        ];

        $response = $this->postJson('/api/property', $data);

        $response->assertStatus(201);

        $property = Property::first();
        $this->assertNotNull($property->watermark_path);
        $this->assertNotEmpty($property->watermarked_images);
        $this->assertEquals('bottom-right', $property->watermark_position);
    }

    public function test_validation_missing_required_fields()
    {
        $response = $this->postJson('/api/property', []);

        $response->assertStatus(400)
            ->assertJson(['message' => 'validation failed'])
            ->assertJsonStructure([
                'errors' => [
                    'property_type',
                    'deal_type',
                    'price',
                    'currency',
                    'area',
                    'address',
                    'latitude',
                    'longitude'
                ]
            ]);
    }

    public function test_validation_with_invalid_property_type()
    {
        $data = [
            'property_type' => 'invalid_type',
            'deal_type' => 'sale',
            'price' => 1000000,
            'currency' => 'RUB',
            'area' => 75,
            'address' => 'Test Address',
            'latitude' => 55.7,
            'longitude' => 37.6
        ];

        $response = $this->postJson('/api/property', $data);

        $response->assertStatus(400)
            ->assertJsonValidationErrors(['property_type']);
    }

    public function test_validation_with_invalid_currency()
    {
        $data = [
            'property_type' => 'apartment',
            'deal_type' => 'sale',
            'price' => 1000000,
            'currency' => 'invalid_currency',
            'area' => 75,
            'address' => 'Test Address',
            'latitude' => 55.7,
            'longitude' => 37.6
        ];

        $response = $this->postJson('/api/property', $data);

        $response->assertStatus(400)
            ->assertJsonValidationErrors(['currency']);
    }

    public function test_validation_with_invalid_coordinates()
    {
        $data = [
            'property_type' => 'apartment',
            'deal_type' => 'sale',
            'price' => 1000000,
            'currency' => 'RUB',
            'area' => 75,
            'address' => 'Test Address',
            'latitude' => 91, 
            'longitude' => 181 
        ];

        $response = $this->postJson('/api/property', $data);

        $response->assertStatus(400)
            ->assertJsonValidationErrors(['latitude', 'longitude']);
    }

    public function test_validation_with_invalid_image_format()
    {
        $invalidFile = UploadedFile::fake()->create('test.pdf', 1024);

        $data = [
            'property_type' => 'apartment',
            'deal_type' => 'sale',
            'price' => 1000000,
            'currency' => 'RUB',
            'area' => 75,
            'address' => 'Test Address',
            'latitude' => 55.7,
            'longitude' => 37.6,
            'images' => [$invalidFile]
        ];

        $response = $this->postJson('/api/property', $data);

        $response->assertStatus(400)
            ->assertJsonValidationErrors(['images.0']);
    }
}