<?php

declare(strict_types=1);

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

use Illuminate\Http\File;

class MediaFile
{
    public static function getMetaData($file): array
    {
        if (is_string($file)) {
            $file = new File($file);
        }
        $fileData = self::getFileMetaDataByGetId3($file);

        return [
            'width' => (int) $fileData['width'] ?? 0,
            'height' => (int) $fileData['height'] ?? 0,
            'duration' => $fileData['duration'] ?? 0,
        ];
    }

    public static function getFileMetaDataByGetId3($file): array
    {
        $getID3 = new \getID3();
        $fileData = $getID3->analyze($file);

        if (!isset($fileData['mime_type'])) {
            return [
                'width' => 0,
                'height' => 0,
                'duration' => 0,
            ];
        }

        if (str_starts_with($fileData['mime_type'], 'video')) {
            return [
                'width' => $fileData['video']['resolution_x'],
                'height' => $fileData['video']['resolution_y'],
                'duration' => $fileData['playtime_seconds'],
            ];
        }

        if (str_starts_with($fileData['mime_type'], 'audio')) {
            return [
                'width' => 0,
                'height' => 0,
                'duration' => $fileData['playtime_seconds'],
            ];
        }

        if (
            isset($fileData['video']['resolution_x'], $fileData['video']['resolution_y'])
            && $fileData['video']['resolution_x'] > 0
            && $fileData['video']['resolution_y'] > 0
        ) {
            return [
                'width' => $fileData['video']['resolution_x'],
                'height' => $fileData['video']['resolution_y'],
                'duration' => 0,
            ];
        }



        if (\in_array($file->getMimeType(), ['image/svg', 'image/svg+xml'], true)) {
            $imageDimensions = self::getImageSizeFromXML($file);
            return [
                'width' => $imageDimensions['width'],
                'height' => $imageDimensions['height'],
                'duration' => 0,
            ];
        }

        if (str_starts_with($fileData['mime_type'], 'image')) {
            throw new \Exception('Image dimensions not found');
        }

        return [
            'width' => 0,
            'height' => 0,
            'duration' => 0,
        ];
    }

//    public static function getFileMetaDataFromUrl(string $fileUrl): array
//    {
//        $mediaType = MimeTypeManager::getMediaType($fileUrl);
//
//        if (MediaTypeEnum::IMAGE === $mediaType) {
//            $imageDimensions = self::getImageDimensionsFromUrl($fileUrl);
//            $width = $imageDimensions['width'];
//            $height = $imageDimensions['height'];
//            return [
//                'width' => $width,
//                'height' => $height,
//                'duration' => 0,
//            ];
//        }
//
//        if (MediaTypeEnum::VIDEO === $mediaType || MediaTypeEnum::AUDIO === $mediaType) {
//            $videoOrAudioMetaData = self::getVideoOrAudioMetaDataFromUrlUsingFFMPEG($fileUrl);
//            $width = $videoOrAudioMetaData['width'];
//            $height = $videoOrAudioMetaData['height'];
//            $duration = $videoOrAudioMetaData['duration'];
//            return [
//                'width' => $width,
//                'height' => $height,
//                'duration' => $duration,
//            ];
//        }
//
//        return [
//            'width' => 0,
//            'height' => 0,
//            'duration' => 0,
//        ];
//    }

//    public static function getImageDimensionsFromUrl(string $imageUrl): array
//    {
//        $width = $height = 0;
//
//        $imageInfo = getimagesize($imageUrl);
//
//        if (false !== $imageInfo) {
//            $width = $imageInfo[0];
//            $height = $imageInfo[1];
//        }
//
//        return [
//            'width' => $width,
//            'height' => $height,
//        ];
//    }

//    /**
//     * Get only video and audio file dimensions and duration from URL using FFMPEG.
//     *
//     * @param string $fileUrl
//     */
//    public static function getVideoOrAudioMetaDataFromUrlUsingFFMPEG($fileUrl): array
//    {
//        $cmd = "ffmpeg -i {$fileUrl} 2>&1 | grep Duration";
//        exec($cmd, $output);
//
//        $width = $height = $duration = 0;
//        if (!empty($output)) {
//            $line = $output[0];
//            preg_match('/Duration: (.*?),/', $line, $matches);
//            preg_match('/(\d+)x(\d+)/', $line, $matches);
//            if (isset($matches[1])) {
//                $duration = $matches[1];
//            }
//            if (isset($matches[1], $matches[2])) {
//                $width = (int)$matches[1];
//                $height = (int)$matches[2];
//            }
//        }
//
//        return [
//            'width' => $width,
//            'height' => $height,
//            'duration' => $duration,
//        ];
//    }

    public static function getMediaOriginalNameFromUrl(string $url): ?string
    {
        return pathinfo($url, PATHINFO_BASENAME);
    }

    private static function getImageSizeFromXML($file): array
    {
        $svgContent = file_get_contents($file->getRealPath());
        if (
            preg_match('/width="([^"]+)"/', $svgContent, $matchesWidth)
            && preg_match('/height="([^"]+)"/', $svgContent, $matchesHeight)
        ) {
            $width = $matchesWidth[1];
            $height = $matchesHeight[1];
        }

        return [
            'width' => $width ?? 0,
            'height' => $height ?? 0,
        ];
    }
}
