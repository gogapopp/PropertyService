<?php

namespace App\Services;

use App\Models\Property;

class PropertyService
{
    protected $currencyService;
    protected $imageService;

    public function __construct(CurrencyService $currencyService, ImageService $imageService)
    {
        $this->currencyService = $currencyService;
        $this->imageService = $imageService;
    }

    public function store(array $data)
    {
        $imageData = $this->imageService->processImagesForCreate(
            $data['images'] ?? null,
            $data['watermark'] ?? null,
            $data['watermark_position'] ?? 'center'
        );

        Property::create([
            'property_type' => $data['property_type'],
            'deal_type' => $data['deal_type'],
            'price' => $data['price'],
            'currency' => $data['currency'],
            'area' => $data['area'],
            'address' => $data['address'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'original_images' => $imageData['original_images'], 
            'watermarked_images' => $imageData['watermarked_images'], 
            'watermark_path' => $imageData['watermark_path'],
            'watermark_position' => $data['watermark_position'] ?? 'center',
            'status' => 'active'
        ]);
    }

    public function update(int $id, array $data): Property
    {
        $property = Property::findOrFail($id);

        $currentImageData = [
            'original_images' => $property->original_images ?? [], 
            'watermarked_images' => $property->watermarked_images ?? [], 
            'watermark_path' => $property->watermark_path
        ];

        if (isset($data['images']) || isset($data['watermark'])) {
            $imageData = $this->imageService->processImagesForUpdate(
                $currentImageData,
                $data['images'] ?? null,
                $data['watermark'] ?? null,
                $data['watermark_position'] ?? $property->watermark_position ?? 'center'
            );

            $data['original_images'] = $imageData['original_images']; 
            $data['watermarked_images'] = $imageData['watermarked_images'];
            $data['watermark_path'] = $imageData['watermark_path'];
        }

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
