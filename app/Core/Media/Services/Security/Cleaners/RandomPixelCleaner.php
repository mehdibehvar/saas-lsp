<?php

declare(strict_types = 1);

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

namespace App\Core\Media\Services\Security\Cleaners;

use App\Core\Media\DTOs\FileSecurityDTO;
use App\Core\Media\Enums\MediaTypeEnum;
use App\Core\Media\Exceptions\MediaSecurityExceptions;
use App\Core\Media\Services\Contracts\Security\Cleaners\RandomPixelCleanerService;
use App\Core\Media\Utilities\MimeTypeManager;
use enshrined\svgSanitize\Sanitizer;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\Response;

class RandomPixelCleaner implements RandomPixelCleanerService
{
    /**
     * Insert random pixel in images.
     *
     * @throws \Exception
     */
    public function handle(FileSecurityDTO $fileSecurityDTO): void
    {
        if (MediaTypeEnum::IMAGE === MimeTypeManager::getMediaType($fileSecurityDTO->getFile())) {
            (\in_array($fileSecurityDTO->getFile()->getMimeType(), ['image/svg', 'image/svg+xml'], true))
                ? $this->randomPixelForSVG($fileSecurityDTO->getFile())
                : $this->randomPixelForImage($fileSecurityDTO->getFile());
        }
    }

    private function randomPixelForSVG(\SplFileInfo|UploadedFile $file): void
    {
        $sanitizer  = new Sanitizer();
        $svg        = file_get_contents($file->getRealPath());
        $cleanedSVG = $sanitizer->sanitize($svg);
        file_put_contents($file->getRealPath(), $cleanedSVG);
    }

    private function randomPixelForImage(\SplFileInfo|UploadedFile $file): void
    {
        $filePath = $file->getRealPath();
        $mime     = mime_content_type($filePath);

        // Load the image
        $image = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($filePath),
            'image/png'  => imagecreatefrompng($filePath),
            'image/gif'  => imagecreatefromgif($filePath),
            'image/bmp'  => imagecreatefrombmp($filePath),
            'image/webp' => imagecreatefromwebp($filePath),
            default      => throw new MediaSecurityExceptions('فرمت تصویر آپلود شده پشتیبانی نمیشود.', Response::HTTP_BAD_REQUEST)
        };

        // Get the image dimensions
        $width  = imagesx($image);
        $height = imagesy($image);

        // Loop through each pixel
        for ($x = 0; $x < $width; ++$x) {
            for ($y = 0; $y < $height; ++$y) {
                // Get the color of the current pixel
                $colorIndex = imagecolorat($image, $x, $y);
                $rgb        = imagecolorsforindex($image, $colorIndex);

                // Add random noise to each color component (R, G, B)
                $noiseRange   = 1; // Adjust this value to control the intensity of the noise
                $rgb['red']   = $this->addNoise($rgb['red'], $noiseRange);
                $rgb['green'] = $this->addNoise($rgb['green'], $noiseRange);
                $rgb['blue']  = $this->addNoise($rgb['blue'], $noiseRange);

                // Set the modified color to the current pixel
                $newColor = imagecolorallocate($image, $rgb['red'], $rgb['green'], $rgb['blue']);
                if (is_int($newColor)) {
                    imagesetpixel($image, $x, $y, $newColor);
                }
            }
        }

        // Save the modified image to a new file
        match ($mime) {
            'image/jpeg' => imagejpeg($image, $filePath),
            'image/png'  => imagepng($image, $filePath),
            'image/gif'  => imagegif($image, $filePath),
            'image/bmp'  => imagebmp($image, $filePath),
            'image/webp' => imagewebp($image, $filePath),
            default      => throw new MediaSecurityExceptions('فرمت تصویر آپلود شده پشتیبانی نمیشود.', Response::HTTP_BAD_REQUEST)
        };

        // Free up memory
        imagedestroy($image);
    }

    private function addNoise($value, $range)
    {
        return max(0, min(255, $value + random_int(-$range, $range)));
    }
}
