<?php

namespace App\Http\Resources\Property;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'property_type' => $this->property_type,
            'deal_type' => $this->deal_type,
            'price' => $this->price,
            'currency' => $this->currency,
            'area' => $this->area,
            'original_images' => $this->original_images,
            'watermarked_images' => $this->watermarked_images,
            'watermark_path' => $this->watermark_path,
            'watermark_position' => $this->watermark_position,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'status' => $this->status,
        ];
    }
}
