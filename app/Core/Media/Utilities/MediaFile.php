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

use App\Core\Media\Enums\MediaTypeEnum;
use Illuminate\Http\File;

class MediaFile
{
    public static function getMetaData($file): array
    {
        if (is_string($file)) {
            $file = new File($file);
        }
        $mimeType = mime_content_type($file->getRealPath());
        $mediaTimeLogger = MediaTimeLogger::getInstance();
        $mediaTimeLogger->start('MediaFile::getVideoMetaDataFromUrlUsingFFPROBE');
        $fileData = self::getFileMetaDataByGetId3($file);
        if (str_starts_with($mimeType, 'video') && $fileData['duration'] === 0) {
            $fileData = self::getVideoMetaDataFromUrlUsingFFPROBE($file->getRealPath());
        }
        elseif (str_starts_with($mimeType, 'audio') && $fileData['duration'] === 0) {
            $fileData = self::getAudioMetaDataFromUrlUsingFFPROBE($file->getRealPath());
        }
        $mediaTimeLogger->finish('MediaFile::getVideoMetaDataFromUrlUsingFFPROBE');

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

        if (
            str_starts_with($fileData['mime_type'], 'video')
            && isset($fileData['video']['resolution_x'], $fileData['video']['resolution_y'], $fileData['playtime_seconds'])
        ) {
            return [
                'width' => $fileData['video']['resolution_x'],
                'height' => $fileData['video']['resolution_y'],
                'duration' => $fileData['playtime_seconds'],
            ];
        }

        if (
            str_starts_with($fileData['mime_type'], 'audio')
            && isset($fileData['playtime_seconds'])
        ) {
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

    public static function getFileMetaDataFromUrl(string $fileUrl): array
    {
        $mediaType = MimeTypeManager::getMediaType($fileUrl);

        if (MediaTypeEnum::IMAGE === $mediaType) {
            $imageDimensions = self::getImageDimensionsFromUrl($fileUrl);
            $width = $imageDimensions['width'];
            $height = $imageDimensions['height'];
            return [
                'width' => $width,
                'height' => $height,
                'duration' => 0,
            ];
        }

        if (MediaTypeEnum::VIDEO === $mediaType) {
            $videoOrAudioMetaData = self::getVideoMetaDataFromUrlUsingFFPROBE($fileUrl);
            $width = $videoOrAudioMetaData['width'];
            $height = $videoOrAudioMetaData['height'];
            $duration = $videoOrAudioMetaData['duration'];
            return [
                'width' => $width,
                'height' => $height,
                'duration' => $duration,
            ];
        }

        if (MediaTypeEnum::AUDIO === $mediaType) {
            $videoOrAudioMetaData = self::getAudioMetaDataFromUrlUsingFFPROBE($fileUrl);
            $width = $videoOrAudioMetaData['width'];
            $height = $videoOrAudioMetaData['height'];
            $duration = $videoOrAudioMetaData['duration'];
            return [
                'width' => $width,
                'height' => $height,
                'duration' => $duration,
            ];
        }

        return [
            'width' => 0,
            'height' => 0,
            'duration' => 0,
        ];
    }

    public static function getImageDimensionsFromUrl(string $imageUrl): array
    {
        $width = $height = 0;

        $imageInfo = getimagesize($imageUrl);

        if (false !== $imageInfo) {
            $width = $imageInfo[0];
            $height = $imageInfo[1];
        }

        return [
            'width' => $width,
            'height' => $height,
        ];
    }

    /**
     * Get only video file dimensions and duration from URL or Path using FFPROBE.
     *
     * @param string $filePath
     */
    public static function getVideoMetaDataFromUrlUsingFFPROBE(string $filePath): array
    {
        // to retry 3 times to skip network issues
        for ($i = 0; $i <= 2 ; $i++ ) {
            $cmd = "ffprobe -v quiet -select_streams v:0 -show_entries stream=width,height,duration -of json $filePath";
            $output = shell_exec($cmd);
            if (!$output) {
                continue;
            }
            $metaData = json_decode($output, true);
            if (!empty($metaData)) {
                break;
            }
        }

        $width = $height = $duration = 0;
        if (!empty($metaData) && isset($metaData['streams'][0])) {
            $videoInfo = $metaData['streams'][0];

            $width = isset($videoInfo['width']) ? (float) $videoInfo['width'] : 0;
            $height = isset($videoInfo['height']) ? (float) $videoInfo['height'] : 0;
            $duration = isset($videoInfo['duration']) ? (float) $videoInfo['duration'] : 0;
        }

        return [
            'width' => $width,
            'height' => $height,
            'duration' => $duration,
        ];
    }

    /**
     * Get only audio file duration from URL or Path using FFPROBE.
     *
     * @param string $filePath
     */
    public static function getAudioMetaDataFromUrlUsingFFPROBE(string $filePath): array
    {
        // to retry 3 times to skip network issues
        for ($i = 0; $i <= 2 ; $i++ ) {
            $cmd = "ffprobe -v quiet -show_entries format=duration -of json $filePath";
            $output = shell_exec($cmd);
            if (!$output) {
                continue;
            }
            $metaData = json_decode($output, true);
            if (!empty($metaData)) {
                break;
            }
        }

        $width = $height = $duration = 0;
        if (!empty($metaData) && isset($metaData['format']['duration'])) {
            $duration = (float) $metaData['format']['duration'];
        }

        return [
            'width' => $width,
            'height' => $height,
            'duration' => $duration,
        ];
    }

    public static function getMediaOriginalNameFromUrl(string $url): ?string
    {
        return pathinfo($url, PATHINFO_BASENAME);
    }

    public static function sanitizeFileName($filename): string
    {
        // جدا کردن نام و پسوند فایل
        $pathInfo = pathinfo($filename);
        $name = $pathInfo['filename'];
        $extension = isset($pathInfo['extension']) ? strtolower($pathInfo['extension']) : '';
        // تعریف تبدیل حروف فارسی به انگلیسی
        $persian = ['ا','ب','پ','ت','ث','ج','چ','ح','خ','د','ذ','ر','ز','ژ','س','ش','ص','ض','ط','ظ','ع','غ','ف','ق','ک','گ','ل','م','ن','و','ه','ی','آ','ؤ','ئ','إ','أ','ة'];
        $latin = ['a','b','p','t','s','j','ch','h','kh','d','z','r','z','zh','s','sh','s','z','t','z','a','gh','f','gh','k','g','l','m','n','v','h','y','a','v','e','e','a','h'];
        // تبدیل حروف فارسی به انگلیسی
        $name = str_replace($persian, $latin, $name);
        // جایگزینی کاراکترهای غیرمجاز با '-'
        $name = preg_replace('/[ _(),]+/', '-', $name);
        // حذف کاراکترهای غیر الفبایی و غیر عددی و '-'
        $name = preg_replace('/[^A-Za-z0-9\-]/', '', $name);
        // تبدیل به حروف کوچک
        $name = strtolower($name);
        // حذف چندین '-' متوالی
        $name = preg_replace('/-+/', '-', $name);
        // حذف '-' از ابتدا و انتها
        $name = trim($name, '-');
        // محدود کردن نام به ۲۳ کاراکتر
        $name = substr($name, 0, 23);
        // تولید ۸ کاراکتر رندوم
        $random = RandomStringGenerator::getInstance()->getRandomString();
        // ترکیب نام و رشته رندوم
        $newName = $name . '-' . $random;
        // اضافه کردن پسوند فایل در صورت وجود
//        if ($extension) {
//            $newName .= '.' . $extension;
//        }
        return $newName;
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
