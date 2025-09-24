<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFactory extends Factory
{
    protected $model = Property::class;

    public function definition(): array
    {
        return [
            'property_type' => $this->faker->randomElement(['apartment', 'house', 'land']),
            'deal_type' => $this->faker->randomElement(['sale', 'rent']),
            'price' => $this->faker->numberBetween(500000, 10000000),
            'currency' => $this->faker->randomElement(['RUB', 'USD', 'EUR', 'KZT', 'TRY', 'CNY', 'AED']),
            'area' => $this->faker->numberBetween(20, 200),
            'address' => $this->faker->address,
            'latitude' => $this->faker->latitude,
            'longitude' => $this->faker->longitude,
            'original_images' => [],
            'watermarked_images' => [],
            'watermark_path' => null,
            'watermark_position' => 'center',
            'status' => 'active'
        ];
    }
}