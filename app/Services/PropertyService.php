<?php

namespace App\Services;

use App\Models\Property;

class PropertyService
{
    protected $currencyService;

    public function __construct(CurrencyService $currencyService)
    {
        $this->currencyService = $currencyService;
    }

    public function store(array $data)
    {
        Property::create([
            'property_type' => $data['property_type'],
            'deal_type' => $data['deal_type'],
            'price' => $data['price'],
            'currency' => $data['currency'],
            'area' => $data['area'],
            'address' => $data['address'],
            'latitude' => $data['latitude'] ,
            'longitude' => $data['longitude'],
            'images' => $data['images'],
            'status' => 'active'
        ]);
    }

    public function update($id, array $data)
    {
        $property = Property::findOrFail($id);
        $property->update($data);

        return $property;
    }

    public function changeStatus($id)
    {
        $property = Property::findOrFail($id);

        $property->status = $property->status === 'active' ? 'inactive' : 'active';
        $property->save();

        return $property;
    }

    public function show()
    {
        return Property::all();
    }

    public function search(array $params)
    {
        $query = Property::where('status', 'active');
        
        if (isset($params['property_type'])) {
            $query->where('property_type', $params['property_type']);
        }

        if (isset($params['deal_type'])) {
            $query->where('deal_type', $params['deal_type']);
        }

        if (isset($params['area_from'])) {
            $query->where('area', '>=', $params['area_from']);
        }

        if (isset($params['area_to'])) {
            $query->where('area', '<=', $params['area_to']);
        }

        if (isset($params['price_from']) || isset($params['price_to'])) {
            if (isset($params['currency'])) {
                $this->advancedPriceFilter($query, $params);
            } else {
                $this->simplePriceFilter($query, $params);
            }
        }

        return $query->get();
    }

    private function simplePriceFilter($query, array $params)
    {
        $query->where('currency', 'RUB');

        if (isset($params['price_from'])) {
            $query->where('price', '>=', $params['price_from']);
        }

        if (isset($params['price_to'])) {
            $query->where('price', '<=', $params['price_to']);
        }
    }

    private function advancedPriceFilter($query, array $params)
    {
        $properties = Property::all();
        $completedIds = [];

        foreach ($properties as $property) {
            $convertedPrice = $this->currencyService->convert($property->price, $property->currency, $params['currency']);

            $valid = true;

            if (isset($params['price_from']) && $convertedPrice <= $params['price_from']) {
                $valid = false;
            }

            if (isset($params['price_to']) && $convertedPrice >= $params['price_to']) {
                $valid = false;
            }

            if ($valid) {
                $completedIds[] = $property->id;
            }
        }
        
        $query->whereIn('id', $completedIds);
    }
}
