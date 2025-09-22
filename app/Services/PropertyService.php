<?php

namespace App\Services;

use App\Models\Property;
use Illuminate\Support\Facades\Log;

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
        $watermarkPath = null;
        if (isset($data['watermark']) && $data['watermark']) {
            $watermarkPath = $this->imageService->saveWatermark($data['watermark']);
        }

        $watermarkPosition = $data['watermark_position'] ?? 'center';
        $originalImages = [];
        $watermarkedImages = [];

        if (isset($data['images']) && is_array($data['images'])) {
            $originalImages = $this->imageService->processImagesWithWatermark($data['images'], null);
            $watermarkedImages = $this->imageService->processImagesWithWatermark($data['images'], $watermarkPath, $watermarkPosition);

            dd('After image processing:', [
                'original_images' => $originalImages,
                'watermarked_images' => $watermarkedImages
            ]);
        }

        $property = Property::create([
            'property_type' => $data['property_type'],
            'deal_type' => $data['deal_type'],
            'price' => $data['price'],
            'currency' => $data['currency'],
            'area' => $data['area'],
            'address' => $data['address'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'original_images' => $originalImages, 
            'watermarked_images' => $watermarkedImages, 
            'watermark_path' => $watermarkPath, 
            'watermark_position' => $watermarkPosition,
            'status' => 'active'
        ]);

        dd('Final property:', $property->toArray());
    }

    public function update(int $id, array $data): Property
    {
        $property = Property::findOrFail($id);

        if (isset($data['images']) && is_array($data['images'])) {
            if ($property->original_images) {
                $this->imageService->deleteImages($property->original_images);
            }
            if ($property->watermarked_images) {
                $this->imageService->deleteImages($property->watermarked_images);
            }

            $data['original_images'] = $this->imageService->processImagesWithWatermark($data['images'], null);
            
            if (isset($data['watermark']) && $data['watermark']) {
                $watermarkPath = $this->imageService->saveWatermark($data['watermark']);
                $data['watermark_path'] = $watermarkPath;
            } else {
                $watermarkPath = $property->watermark_path;
            }
            $watermarkPosition = $data['watermark_position'] ?? $property->watermark_position ?? 'center';

            
            $data['watermarked_images'] = $this->imageService->processImagesWithWatermark($data['images'], $watermarkPath, $watermarkPosition);
        }
        elseif (isset($data['watermark']) || isset($data['watermark_position'])) {
            if ($property->original_images) {
                if ($property->watermarked_images) {
                    $this->imageService->deleteImages($property->watermarked_images);
                }

                $watermarkPath = isset($data['watermark']) ? $this->imageService->saveWatermark($data['watermark']) : $property->watermark_path;
                $watermarkPosition = $data['watermark_position'] ?? $property->watermark_position ?? 'center';
                
                $newWatermarkedImages = [];
                foreach ($property->original_images as $originalPath) {
                    $originalFullPath = storage_path('app/public/' . $originalPath);
                    if (file_exists($originalFullPath)) {
                        $filename = 'image_' . time() . '_' . uniqid() . '.' . pathinfo($originalPath, PATHINFO_EXTENSION);
                        $watermarkedPath = 'properties/images/' . $filename;
                        $watermarkedFullPath = storage_path('app/public/' . $watermarkedPath);
                        
                        copy($originalFullPath, $watermarkedFullPath);
                        
                        if ($watermarkPath) {
                            $this->imageService->addWatermarkToImage($watermarkedPath, $watermarkPath, $watermarkPosition);
                        }
                        
                        $newWatermarkedImages[] = $watermarkedPath;
                    }
                }
                
                $updateData['watermarked_images'] = $newWatermarkedImages;
                
                if (isset($data['watermark'])) {
                    if ($property->watermark_path) {
                        $this->imageService->deleteWatermark($property->watermark_path);
                    }
                    $updateData['watermark_path'] = $watermarkPath;
                }
            }
        }

        unset($updateData['images']);
        unset($updateData['watermark']);

        $property->update($updateData);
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
