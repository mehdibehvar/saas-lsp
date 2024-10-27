<?php

namespace App\Core\Media\Utilities;

use App\Core\Media\DTOs\MediaDefaultResponseDTO;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Vite;

class MediaDefaultReplacement
{
    public static function handleDefaultMedia(string $defaultFilePath): MediaDefaultResponseDTO
    {
        $fileDetails = self::getFileDetails($defaultFilePath);

        return new MediaDefaultResponseDTO(
            url: $fileDetails['url'],
            mimeType: $fileDetails['mime_type'],
            extension: $fileDetails['extension'],
            size: $fileDetails['size'],
            humanReadableSize: $fileDetails['human_readable_size'],
            originalName: $fileDetails['original_name'],
            metaData: $fileDetails['meta_data'],
            mediumThumbnail: $fileDetails['medium_thumbnail'],
            smallThumbnail: $fileDetails['small_thumbnail']
        );
    }

    private static function fileExistsInResourcesAssets(string $filePath): bool
    {
        return File::exists($filePath);
    }

    private static function getFileDetails(string $filePath): array
    {
        return Cache::rememberForever('media_default_replacement:' . $filePath, function () use ($filePath) {
            $baseFilePath = base_path($filePath);
            $fileSize = File::size($baseFilePath);
            return [
                'url' => Vite::asset($filePath),
                'mime_type' => File::mimeType($baseFilePath),
                'extension' => File::extension($baseFilePath),
                'size' => $fileSize,
                'human_readable_size' => file_size_human_readable($fileSize),
                'original_name' => File::name($baseFilePath),
                'meta_data' => [
                    'original_width' => (int) getimagesize($baseFilePath)[0] ?? 0,
                    'original_height' => (int) getimagesize($baseFilePath)[1] ?? 0,
                    'duration' => 0,
                ],
                'small_thumbnail' => [
                    'url' => self::getConversionUrl($filePath, 'small'),
                    'width' => (int) getimagesize($baseFilePath)[0] ?? 0,
                    'height' => (int) getimagesize($baseFilePath)[1] ?? 0,
                ],
                'medium_thumbnail' => [
                    'url' => self::getConversionUrl($filePath, 'medium'),
                    'width' => (int) getimagesize($baseFilePath)[0] ?? 0,
                    'height' => (int) getimagesize($baseFilePath)[1] ?? 0,
                ],
            ];
        });
    }

    private static function getConversionUrl(string $filePath, string $conversion): string
    {
        $directoryPath = dirname($filePath);
        $fileNameWithoutExtension = File::name(base_path($filePath));
        $fullPathWithoutExtension = $directoryPath . '/' . $fileNameWithoutExtension;

        $conversionFullPath = $fullPathWithoutExtension . '-' . $conversion . '.' . File::extension(base_path($filePath));
        if (self::fileExistsInResourcesAssets(base_path($conversionFullPath))) {
            return Vite::asset($conversionFullPath);
        }

        return Vite::asset($filePath);
    }
}
