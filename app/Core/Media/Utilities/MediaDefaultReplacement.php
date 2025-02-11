<?php


/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Media\Utilities;

use App\Core\Media\DTOs\MediaDefaultResponseDTO;
use App\Core\Media\Enums\MediaDefaultsEnum;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Vite;

class MediaDefaultReplacement
{
    public static function handleDefaultMedia(string $defaultFilePath): MediaDefaultResponseDTO
    {
        try {
            $fileDetails = self::getFileDetails($defaultFilePath);
        } catch (\Exception $e) {
            $fileDetails = self::getFileDetails(MediaDefaultsEnum::IMAGE1280x720->value);
        }

        return new MediaDefaultResponseDTO(
            url: $fileDetails['url'],
            mimeType: $fileDetails['mime_type'],
            format: $fileDetails['format'],
            type: $fileDetails['type'],
            extension: $fileDetails['extension'],
            size: $fileDetails['size'],
            sizeDetails: $fileDetails['size_details'],
            humanReadableSize: $fileDetails['human_readable_size'],
            name: $fileDetails['name'],
            metaData: $fileDetails['meta_data'],
            mediumThumbnail: $fileDetails['medium_thumbnail'],
            smallThumbnail: $fileDetails['small_thumbnail'],
            dimension: $fileDetails['dimension'],
        );
    }

    private static function fileExistsInResourcesAssets(string $filePath): bool
    {
        return File::exists($filePath);
    }

    private static function getFileDetails(string $filePath): array
    {
        return Cache::rememberForever('media_default_replacement:' . $filePath, static function () use ($filePath) {
            $baseFilePath = base_path($filePath);
            $imageSize    = getimagesize($baseFilePath);
            $fileSize     = File::size($baseFilePath);
            $mimeType     = File::mimeType($baseFilePath);
            list('type' => $type, 'format' => $format) =
                MediaPropertyUtility::getTypeAndFormat($mimeType);

            return [
                'url'                 => Vite::asset($filePath),
                'mime_type'           => File::mimeType($baseFilePath),
                'extension'           => File::extension($baseFilePath),
                'size'                => $fileSize,
                'size_details'        => MediaPropertyUtility::getSizeDetails($fileSize),
                'type'                => $type,
                'format'              => $format,
                'human_readable_size' => file_size_human_readable($fileSize),
                'name'                => File::name($baseFilePath),
                'meta_data'           => [
                    'original_width'  => (int) $imageSize[0]  ?? 0,
                    'original_height' => (int) $imageSize[1] ?? 0,
                    'duration'        => 0,
                ],
                'dimension'        => resolve(MediaPropertyUtility::class)->calculate((int)$imageSize[0], (int)$imageSize[1]),
                'small_thumbnail'  => self::getConversion($filePath, 'small'),
                'medium_thumbnail' => self::getConversion($filePath, 'medium'),
            ];
        });
    }

    private static function getConversion(string $filePath, string $conversion): array
    {
        $baseFilePath = self::getConversionPath($filePath, $conversion);
        $imageSize    = getimagesize(base_path($baseFilePath));

        return [
            'url'    => Vite::asset($baseFilePath),
            'width'  => (int) $imageSize[0]  ?? 0,
            'height' => (int) $imageSize[1] ?? 0,
        ];
    }

    private static function getConversionPath(string $filePath, string $conversion): string
    {
        $directoryPath            = \dirname($filePath);
        $fileNameWithoutExtension = File::name(base_path($filePath));
        $fullPathWithoutExtension = $directoryPath . '/' . $fileNameWithoutExtension;

        $conversionFullPath = $fullPathWithoutExtension . '-' . $conversion . '.' . File::extension(base_path($filePath));
        if (self::fileExistsInResourcesAssets(base_path($conversionFullPath))) {
            return $conversionFullPath;
        }

        return $filePath;
    }
}
