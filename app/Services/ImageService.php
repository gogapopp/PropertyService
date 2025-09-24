<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Http\UploadedFile;

class ImageService
{
    private const IMAGES_PATH = 'properties/images';
    private const WATERMARKS_PATH = 'properties/watermarks';
    private const PADDING = 20;


    public function processImagesForCreate(?array $images = null, ?UploadedFile $watermark = null, string $watermarkPosition = 'center')
    {
        $result = [
            'original_images' => [],
            'watermarked_images' => [],
            'watermark_path' => null
        ];

        if ($watermark) {
            $result['watermark_path'] = $this->saveWatermark($watermark);
        }

        if ($images) {
            foreach ($images as $image) {
                $originalPath = $this->saveOriginalImage($image);
                $result['original_images'][] = $originalPath;

                if ($result['watermark_path']) {
                    $watermarkedPath = $this->addWatermarkToImage($originalPath, $result['watermark_path'], $watermarkPosition);
                    $result['watermarked_images'][] = $watermarkedPath;
                }
            }
        }

        return $result;
    }

    public function processImagesForUpdate(array $currentData, ?array $images = null, ?UploadedFile $watermark = null, string $watermarkPosition = 'center') 
    {
        $result = [
            'original_images' => $currentData['original_images'] ?? [],
            'watermarked_images' => $currentData['watermarked_images'] ?? [],
            'watermark_path' => $currentData['watermark_path'] ?? null
        ];

        if ($images) {
            $this->deleteImages($result['original_images']);
            $this->deleteImages($result['watermarked_images']);

            $result['original_images'] = [];
            $result['watermarked_images'] = [];

            foreach ($images as $image) {
                $originalPath = $this->saveOriginalImage($image);
                $result['original_images'][] = $originalPath;
            }
        }

        if ($watermark) {
            if ($result['watermark_path']) {
                $this->deleteFile($result['watermark_path']);
            }

            $result['watermark_path'] = $this->saveWatermark($watermark);

            $this->deleteImages($result['watermarked_images']);
            $result['watermarked_images'] = [];
        }

        if ($result['watermark_path'] && !empty($result['original_images'])) {
            foreach ($result['original_images'] as $originalPath) {
                $watermarkedPath = $this->addWatermarkToImage($originalPath, $result['watermark_path'], $watermarkPosition);
                $result['watermarked_images'][] = $watermarkedPath;
            }
        }

        return $result;
    }

    public function deleteAllPropertyImages(?array $originalImages = null, ?array $watermarkedImages = null, ?string $watermarkPath = null)
    {
        if ($originalImages) {
            $this->deleteImages($originalImages);
        }

        if ($watermarkedImages) {
            $this->deleteImages($watermarkedImages);
        }

        if ($watermarkPath) {
            $this->deleteFile($watermarkPath);
        }
    }

    private function saveOriginalImage(UploadedFile $image)
    {
        $fileName = uniqid() . '_' . time() . '.' . $image->getClientOriginalExtension();
        $path = self::IMAGES_PATH . '/originals/' . $fileName;
        
        Storage::disk('public')->putFileAs(
            self::IMAGES_PATH . '/originals',
            $image,
            $fileName
        );

        return $path;
    }

    private function saveWatermark(UploadedFile $watermark)
    {
        $fileName = uniqid() . '_watermark_' . time() . '.' . $watermark->getClientOriginalExtension();
        $path = self::WATERMARKS_PATH . '/' . $fileName;
        
        Storage::disk('public')->putFileAs(
            self::WATERMARKS_PATH,
            $watermark,
            $fileName
        );

        return $path;
    }

    private function addWatermarkToImage(string $originalImagePath, string $watermarkPath, string $position = 'center')
    {
        $originalFullPath = Storage::disk('public')->path($originalImagePath);
        $watermarkFullPath = Storage::disk('public')->path($watermarkPath);

        $image = Image::read($originalFullPath);
        $watermark = Image::read($watermarkFullPath);

        $imageWidth = $image->width();
        $imageHeight = $image->height();
        $watermarkWidth = $watermark->width();
        $watermarkHeight = $watermark->height();

        [$x, $y] = $this->calculateWatermarkPosition($position, $imageWidth, $imageHeight, $watermarkWidth, $watermarkHeight);

        $image->place($watermark, 'top-left', $x, $y);

        $fileName = uniqid() . '_watermarked_' . time() . '.jpg';
        $watermarkedPath = self::IMAGES_PATH . '/watermarked/' . $fileName;
        $watermarkedFullPath = Storage::disk('public')->path($watermarkedPath);

        $directory = dirname($watermarkedFullPath);
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $image->save($watermarkedFullPath);

        return $watermarkedPath;
    }

    private function calculateWatermarkPosition(string $position, int $imageWidth, int $imageHeight, int $watermarkWidth, int $watermarkHeight)
    {
        $padding = self::PADDING; 

        return match($position) {
            'top-left' => [$padding, $padding],
            'top' => [($imageWidth - $watermarkWidth) / 2, $padding],
            'top-right' => [$imageWidth - $watermarkWidth - $padding, $padding],

            'center-left' => [$padding, ($imageHeight - $watermarkHeight) / 2],
            'center' => [($imageWidth - $watermarkWidth) / 2, ($imageHeight - $watermarkHeight) / 2],
            'center-right' => [$imageWidth - $watermarkWidth - $padding, ($imageHeight - $watermarkHeight) / 2],

            'bottom-left' => [$padding, $imageHeight - $watermarkHeight - $padding],
            'bottom' => [($imageWidth - $watermarkWidth) / 2, $imageHeight - $watermarkHeight - $padding],
            'bottom-right' => [$imageWidth - $watermarkWidth - $padding, $imageHeight - $watermarkHeight - $padding],

            default => [($imageWidth - $watermarkWidth) / 2, ($imageHeight - $watermarkHeight) / 2], 
        };
    }

    private function deleteImages(array $imagePaths)
    {
        foreach ($imagePaths as $path) {
            $this->deleteFile($path);
        }
    }

    private function deleteFile(string $path)
    {
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}