<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_properties_without_filters()
    {
        Property::factory()->count(3)->create(['status' => 'active']);
        Property::factory()->create(['status' => 'inactive']);

        $response = $this->getJson('/api/property/search');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_filter_by_property_type()
    {
        Property::factory()->create([
            'property_type' => 'apartment',
            'status' => 'active'
        ]);
        Property::factory()->create([
            'property_type' => 'house',
            'status' => 'active'
        ]);

        $response = $this->getJson('/api/property/search?property_type=apartment');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.property_type', 'apartment');
    }

    public function test_filter_by_deal_type()
    {
        Property::factory()->create([
            'deal_type' => 'sale',
            'status' => 'active'
        ]);
        Property::factory()->create([
            'deal_type' => 'rent',
            'status' => 'active'
        ]);

        $response = $this->getJson('/api/property/search?deal_type=rent');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.deal_type', 'rent');
    }

    public function test_filter_by_area()
    {
        Property::factory()->create(['area' => 50, 'status' => 'active']);
        Property::factory()->create(['area' => 75, 'status' => 'active']);
        Property::factory()->create(['area' => 100, 'status' => 'active']);

        $response = $this->getJson('/api/property/search?area_from=60&area_to=90');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.area', 75);
    }

    public function test_filter_by_price_rub_only()
    {
        Property::factory()->create([
            'price' => 1000000,
            'currency' => 'RUB',
            'status' => 'active'
        ]);
        Property::factory()->create([
            'price' => 2000000,
            'currency' => 'RUB',  
            'status' => 'active'
        ]);
        Property::factory()->create([
            'price' => 3000000,
            'currency' => 'RUB',
            'status' => 'active'
        ]);

        $response = $this->getJson('/api/property/search?price_from=1500000&price_to=2500000');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.price', 2000000);
    }

    public function test_search_with_currency_conversion_eur_to_rub()
    {
        Property::factory()->create([
            'price' => 10000000,
            'currency' => 'RUB',
            'status' => 'active'  
        ]);
        
        Property::factory()->create([
            'price' => 120000,
            'currency' => 'EUR',
            'status' => 'active'
        ]);

        $response = $this->getJson('/api/property/search?price_from=95000&price_to=105000&currency=EUR');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_currency_search_currencies()
    {
        Property::factory()->create([
            'price' => 5000000,
            'currency' => 'RUB',
            'status' => 'active'
        ]);
        
        Property::factory()->create([
            'price' => 48000,
            'currency' => 'USD', 
            'status' => 'active'
        ]);
        
        Property::factory()->create([
            'price' => 45000,
            'currency' => 'EUR',
            'status' => 'active'
        ]);

        $response = $this->getJson('/api/property/search?price_from=35000&price_to=62000&currency=USD');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_currency_search_with_no_matches()
    {
        Property::factory()->create([
            'price' => 1000000, 
            'currency' => 'RUB',
            'status' => 'active'
        ]);

        $response = $this->getJson('/api/property/search?price_from=500000&price_to=1000000&currency=USD');

        $response->assertStatus(200)
            ->assertJsonCount(0, 'data');
    }

    public function test_returns_only_active_properties()
    {
        Property::factory()->create(['status' => 'active']);
        Property::factory()->create(['status' => 'inactive']);

        $response = $this->getJson('/api/property/search');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }
}