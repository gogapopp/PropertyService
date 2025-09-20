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
}
