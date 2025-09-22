<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ImageService
{
    protected string $imagesPath = 'properties/images/';
    protected string $watermarksPath = 'watermarks/';
    
    public function saveWatermark(UploadedFile $watermark): string
    {
        $filename = 'watermark_' . time() . '.' . $watermark->getClientOriginalExtension();
        $path = $this->watermarksPath . $filename;
        
        $this->ensureDirectoryExists($this->watermarksPath);
        
        $fullPath = storage_path('app/public/' . $path);
        $watermark->move(dirname($fullPath), basename($fullPath));
        
        return $path;
    }

    public function processImagesWithWatermark(array $images, ?string $watermarkPath, string $position = 'center'): array
    {
        if (empty($images)) {
            return [];
        }

        $this->ensureDirectoryExists($this->imagesPath);
        $processedImages = [];

        foreach ($images as $image) {
            if (!$image instanceof UploadedFile || !$image->isValid()) {
                continue;
            }

            $filename = 'image_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $imagePath = $this->imagesPath . $filename;
            $fullImagePath = storage_path('app/public/' . $imagePath);
            
            $image->move(dirname($fullImagePath), basename($fullImagePath));
            
            if ($watermarkPath) {
                $this->addWatermarkToImage($imagePath, $watermarkPath, $position);
            }
            
            $processedImages[] = $imagePath;
        }

        return $processedImages;
    }

    public function addWatermarkToImage(string $imagePath, string $watermarkPath, string $position): void
    {
        $fullImagePath = storage_path('app/public/' . $imagePath);
        $fullWatermarkPath = storage_path('app/public/' . $watermarkPath);
        
        $image = Image::read($fullImagePath);
        $watermark = Image::read($fullWatermarkPath);
        
        $watermarkWidth = (int)($image->width() * 0.3);
        $watermark = $watermark->scale(width: $watermarkWidth);
        
        [$x, $y] = $this->getWatermarkCoordinates($image, $watermark, $position);
        
        $image->place($watermark, 'top-left', (int)$x, (int)$y, 100);
        
        $image->save($fullImagePath, 95);            
    }

    private function getWatermarkCoordinates($image, $watermark, string $position): array
    {
        $padding = 30;
        $imageWidth = $image->width();
        $imageHeight = $image->height();
        $watermarkWidth = $watermark->width();
        $watermarkHeight = $watermark->height();
        
        return match ($position) {
            'top-left' => [$padding, $padding],
            'top-center' => [($imageWidth - $watermarkWidth) / 2, $padding],
            'top-right' => [$imageWidth - $watermarkWidth - $padding, $padding],

            'middle-left' => [$padding, ($imageHeight - $watermarkHeight) / 2],
            'center' => [($imageWidth - $watermarkWidth) / 2, ($imageHeight - $watermarkHeight) / 2],
            'middle-right' => [$imageWidth - $watermarkWidth - $padding, ($imageHeight - $watermarkHeight) / 2],

            'bottom-left' => [$padding, $imageHeight - $watermarkHeight - $padding],
            'bottom-center' => [($imageWidth - $watermarkWidth) / 2, $imageHeight - $watermarkHeight - $padding],
            'bottom-right' => [$imageWidth - $watermarkWidth - $padding, $imageHeight - $watermarkHeight - $padding],

            default => [($imageWidth - $watermarkWidth) / 2, ($imageHeight - $watermarkHeight) / 2]
        };
    }

    public function deleteImages(array $images)
    {
        foreach ($images as $image) {
            $fullPath = storage_path('app/public/' . $image);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }

    public function deleteWatermark(string $watermarkPath)
    {
        $fullPath = storage_path('app/public/' . $watermarkPath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    private function ensureDirectoryExists(string $path)
    {
        $fullPath = storage_path('app/public/' . $path);
        if (!File::exists($fullPath)) {
            File::makeDirectory($fullPath, 0755, true);
        }
    }
}