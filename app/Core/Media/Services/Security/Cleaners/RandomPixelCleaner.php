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
    private int $maxNoiseRange = 2;
    private int $pixelChangePercentage = 5;
    private int $colorThreshold = 3;
    private int $maxProcessingTime = 30;
    private int $maxSamplePixels = 1000000;

    /**
     * Insert random pixel in images.
     *
     * @throws \Exception
     */
    public function handle(FileSecurityDTO $fileSecurityDTO): void
    {
        dd('test');
        if (MediaTypeEnum::IMAGE === MimeTypeManager::getMediaType($fileSecurityDTO->getFile())) {
            $mimeType = $fileSecurityDTO->getFile()->getMimeType();
            match(true) {
                \in_array($mimeType, ['image/svg', 'image/svg+xml'], true) => $this->randomPixelForSVG($fileSecurityDTO->getFile()),
                $mimeType === 'image/gif' => $this->randomPixelForGif($fileSecurityDTO->getFile()),
                default => $this->randomPixelForImage($fileSecurityDTO->getFile())
            };
        }
    }

    private function randomPixelForSVG(\SplFileInfo|UploadedFile $file): void
    {
        $sanitizer  = new Sanitizer();
        $svg        = file_get_contents($file->getRealPath());
        $cleanedSVG = $sanitizer->sanitize($svg);
        file_put_contents($file->getRealPath(), $cleanedSVG);
    }

    private function randomPixelForGif(\SplFileInfo|UploadedFile $file): void
    {
        $filePath = $file->getRealPath();

        $gif = new \Imagick($filePath);
        $totalFrames = $gif->getNumberImages();
        $framesToChange = (int)($totalFrames * ($this->pixelChangePercentage / 100));
        $allFrames = range(0, $totalFrames - 1);
        shuffle($allFrames);
        $framesToChange = array_slice($allFrames, 0, $framesToChange);

        foreach ($framesToChange as $i) {
            $gif->setIteratorIndex($i);
            $frame = $gif->getImage();
            $this->modifyImageFrame($frame);
            $gif->setImage($frame);
        }

        $gif->writeImages($filePath, true);
    }

    private function randomPixelForImage(\SplFileInfo|UploadedFile $file): void
    {
        $filePath = $file->getRealPath();
        $mime     = mime_content_type($filePath);

        // Load the image
        $image = $this->createImageFromFile($filePath, $mime);

        // Get the image dimensions
        $width  = imagesx($image);
        $height = imagesy($image);

        $totalColors = $this->estimateUniqueColors($image, $width, $height);
        $noiseRange = $this->determineNoiseRange($totalColors);

        $pixelsToChange = $this->getPixelsToChange($width, $height);

        foreach ($pixelsToChange as [$x, $y]) {
            $this->modifyPixel($image, $x, $y, $noiseRange, $mime);
        }

        $this->saveImage($image, $filePath, $mime);
        imagedestroy($image);
    }

    private function createImageFromFile(string $filePath, string $mime)
    {
        $image = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($filePath),
            'image/png' => imagecreatefrompng($filePath),
            'image/gif' => imagecreatefromgif($filePath),
            'image/bmp' => imagecreatefrombmp($filePath),
            'image/webp' => imagecreatefromwebp($filePath),
            default => throw new MediaSecurityExceptions('Unsupported image format.', Response::HTTP_BAD_REQUEST)
        };

        if ($mime === 'image/png') {
            imagealphablending($image, false);
            imagesavealpha($image, true);
        }

        return $image;
    }

    private function estimateUniqueColors($image, $width, $height): int
    {
        $colors = [];
        $sampleSize = min($width * $height, $this->maxSamplePixels);
        $step = max(1, (int)(($width * $height) / $sampleSize));

        for ($i = 0; $i < $sampleSize; $i += $step) {
            $x = $i % $width;
            $y = (int)($i / $width);
            $colorIndex = imagecolorat($image, $x, $y);
            $colors[$colorIndex] = true;
        }

        return count($colors);
    }

    private function determineNoiseRange(int $totalColors): int
    {
        if ($totalColors <= 2) {
            return 0; // No noise for binary images
        } elseif ($totalColors <= 16) {
            return 1; // Minimal noise for images with limited colors
        } else {
            return $this->maxNoiseRange;
        }
    }

    private function getPixelsToChange(int $width, int $height): array
    {
        $totalPixels = $width * $height;
        $pixelsToChange = (int) ($totalPixels * ($this->pixelChangePercentage / 100));
        $allPixels = [];

        for ($x = 0; $x < $width; ++$x) {
            for ($y = 0; $y < $height; ++$y) {
                $allPixels[] = [$x, $y];
            }
        }

        shuffle($allPixels);
        return array_slice($allPixels, 0, $pixelsToChange);
    }

    private function modifyPixel($image, int $x, int $y, int $noiseRange, string $mime): void
    {
        $colorIndex = imagecolorat($image, $x, $y);
        $color = imagecolorsforindex($image, $colorIndex);

        $newColor = $this->addNoiseToColor($color, $noiseRange);

        if ($mime === 'image/png' && isset($color['alpha'])) {
            $newColor = imagecolorallocatealpha(
                $image,
                $newColor['red'],
                $newColor['green'],
                $newColor['blue'],
                $color['alpha']
            );
        } else {
            $newColor = imagecolorallocate(
                $image,
                $newColor['red'],
                $newColor['green'],
                $newColor['blue']
            );
        }

        if (is_int($newColor)) {
            imagesetpixel($image, $x, $y, $newColor);
        }
    }

    private function addNoiseToColor(array $color, int $noiseRange): array
    {
        $newColor = [];
        foreach (['red', 'green', 'blue'] as $channel) {
            $noise = random_int(-$noiseRange, $noiseRange);
            if (abs($noise) >= $this->colorThreshold) {
                $newColor[$channel] = max(0, min(255, $color[$channel] + $noise));
            } else {
                $newColor[$channel] = $color[$channel];
            }
        }
        return $newColor;
    }

    private function addNoiseToColorForGif(array $color, int $noiseRange): array
    {
        $newColor = [];
        foreach (['r', 'g', 'b', 'a'] as $channel) {
            $noise = random_int(-$noiseRange, $noiseRange);
            if (abs($noise) >= $this->colorThreshold) {
                $newColor[$channel] = max(0, min(255, $color[$channel] + $noise));
            } else {
                $newColor[$channel] = $color[$channel];
            }
        }
        return $newColor;
    }

    private function saveImage($image, string $filePath, string $mime): void
    {
        switch ($mime) {
            case 'image/jpeg':
                imagejpeg($image, $filePath, 100); // Max quality to preserve original
                break;
            case 'image/png':
                imagepng($image, $filePath, 0); // No compression to preserve quality
                break;
            case 'image/gif':
                imagegif($image, $filePath);
                break;
            case 'image/bmp':
                imagebmp($image, $filePath);
                break;
            case 'image/webp':
                imagewebp($image, $filePath, 100); // Max quality
                break;
            default:
                throw new MediaSecurityExceptions('Unsupported image format.', Response::HTTP_BAD_REQUEST);
        }
    }

    private function modifyImageFrame(\Imagick $frame): void
    {
        $width = $frame->getImageWidth();
        $height = $frame->getImageHeight();

        $pixelsToChange = $this->getPixelsToChange($width, $height);

        foreach ($pixelsToChange as [$x, $y]) {
            $color = $frame->getImagePixelColor($x, $y);
            $rgb = $color->getColor();
            $newColor = $this->addNoiseToColorForGif($rgb, $this->maxNoiseRange);
            $newPixel = new \ImagickPixel();
            $newPixel->setColor("rgba({$newColor['r']},{$newColor['g']},{$newColor['b']},{$newColor['a']})");

            $draw = new \ImagickDraw();
            $draw->setFillColor($newPixel);
            $draw->point($x, $y);

            $frame->drawImage($draw);
        }
    }
}
