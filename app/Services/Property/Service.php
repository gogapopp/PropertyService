<?php

namespace App\Services\Property;

use App\Models\Property;

class Service
{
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

        if (isset($params['price_from'])) {
            $query->where('price', '>=', $params['price_from']);
        }

        if (isset($params['price_to'])) {
            $query->where('price', '<=', $params['price_to']);
        }

        if (isset($params['area_from'])) {
            $query->where('area', '>=', $params['area_from']);
        }

        if (isset($params['area_to'])) {
            $query->where('area', '<=', $params['area_to']);
        }

        return $query->get();
    }
}
