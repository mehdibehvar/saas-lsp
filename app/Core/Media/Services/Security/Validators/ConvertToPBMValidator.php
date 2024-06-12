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

namespace App\Core\Media\Services\Security\Validators;

use App\Core\Media\DTOs\FileSecurityDTO;
use App\Core\Media\Enums\MediaTypeEnum;
use App\Core\Media\Services\Contracts\Security\Validators\ConvertToPBMValidatorService;
use App\Core\Media\Utilities\MimeTypeManager;
use Illuminate\Http\UploadedFile;

class ConvertToPBMValidator implements ConvertToPBMValidatorService
{
    /**
     * convert to PBM format, then convert to target format.
     *
     * @throws \Exception
     */
    public function handle(FileSecurityDTO $fileSecurityDTO): void
    {
        if (MediaTypeEnum::IMAGE === MimeTypeManager::getMediaType($fileSecurityDTO->getFile())
            && !\in_array($fileSecurityDTO->getFile()->getMimeType(), ['image/svg', 'image/svg+xml', 'image/png'], true)
        ) {
            $this->regenerateImage($fileSecurityDTO->getFile());
        }
    }

    /**
     * @throws \ImagickException
     */
    private function regenerateImage(\SplFileInfo|UploadedFile $file): void
    {
        $realPath = $file->getRealPath();
        $realExtension = $file->getExtension();
        $realFormat = ($file instanceof UploadedFile) ? $file->getClientOriginalExtension() : $file->getExtension();
        $originalImage = new \Imagick($realPath);
        $originalColors = $this->getOriginalColors($file);

        // PBM file
        $image = new \Imagick($realPath);
        $pixels = $image->exportImagePixels(
            0,
            0,
            $image->getImageWidth(),
            $image->getImageHeight(),
            'RGB',
            \Imagick::PIXEL_CHAR
        );
        $image->setImageFormat('pbm');
        $pbmPath = str_replace($realExtension, 'pbm', $realPath);
        $image->writeImage($pbmPath);
        $image->destroy();

        // Target format
        $targetImage = new \Imagick($pbmPath);
        $targetImage->setSize($originalImage->getImageWidth(), $originalImage->getImageHeight());
        $targetImage->setImageFormat($realFormat);
        $targetImage->importImagePixels(
            0,
            0,
            $targetImage->getImageWidth(),
            $targetImage->getImageHeight(),
            'RGB',
            \Imagick::PIXEL_CHAR,
            $pixels
        );
        $targetImage->writeImage($realPath);
        $targetImage->destroy();

        $this->setOriginalColors($file, $originalColors);
    }

    private function getOriginalColors($file): array
    {
        $mime = $file->getMimeType();
        $filePath = $file->getRealPath();
        $colors = [];
        if (\in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/bmp', 'image/webp'], true)) {
            // Load the image

            $image = match ($mime) {
                'image/jpeg' => imagecreatefromjpeg($filePath),
                'image/png' => imagecreatefrompng($filePath),
                'image/gif' => imagecreatefromgif($filePath),
                'image/bmp' => imagecreatefrombmp($filePath),
                'image/webp' => imagecreatefromwebp($filePath),
                default => null,
            };

            // Get the image dimensions
            $width = imagesx($image);
            $height = imagesy($image);
            for ($x = 0; $x < $width; ++$x) {
                for ($y = 0; $y < $height; ++$y) {
                    $colorIndex = imagecolorat($image, $x, $y);
                    $rgb = imagecolorsforindex($image, $colorIndex);
                    $colors[] = $rgb;
                }
            }
        }

        return $colors;
    }

    private function setOriginalColors($file, $colors): void
    {
        $mime = $file->getMimeType();
        $filePath = $file->getRealPath();
        $index = 0;
        if (\in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/bmp', 'image/webp'], true)) {
            // Load the image
            $image = match ($mime) {
                'image/jpeg' => imagecreatefromjpeg($filePath),
                'image/png' => imagecreatefrompng($filePath),
                'image/gif' => imagecreatefromgif($filePath),
                'image/bmp' => imagecreatefrombmp($filePath),
                'image/webp' => imagecreatefromwebp($filePath),
                default => null,
            };

            // Get the image dimensions
            $width = imagesx($image);
            $height = imagesy($image);
            for ($x = 0; $x < $width; ++$x) {
                for ($y = 0; $y < $height; ++$y) {
                    $color = $colors[$index];
                    $newColor = imagecolorallocate($image, $color['red'], $color['green'], $color['blue']);
                    if (is_int($newColor)){
                        imagesetpixel($image, $x, $y, $newColor);
                    }
                    ++$index;
                }
            }

            match ($mime) {
                'image/jpeg' => imagejpeg($image, $filePath),
                'image/png' => imagepng($image, $filePath),
                'image/gif' => imagegif($image, $filePath),
                'image/bmp' => imagebmp($image, $filePath),
                'image/webp' => imagewebp($image, $filePath),
                default => null,
            };

            imagedestroy($image);
        }
    }
}
