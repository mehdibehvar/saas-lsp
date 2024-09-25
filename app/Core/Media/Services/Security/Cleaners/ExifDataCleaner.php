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
use App\Core\Media\Services\Contracts\Security\Cleaners\ExifDataCleanerService;
use App\Core\Media\Utilities\MimeTypeManager;
use Illuminate\Http\UploadedFile;

class ExifDataCleaner implements ExifDataCleanerService
{
    /**
     * Replace EXIF data.
     *
     * @throws \Exception
     */
    public function handle(FileSecurityDTO $fileSecurityDTO): bool
    {
        if (MediaTypeEnum::IMAGE === MimeTypeManager::getMediaType($fileSecurityDTO->getFile())
            && !\in_array($fileSecurityDTO->getFile()->getMimeType(), ['image/svg', 'image/svg+xml'], true)
        ) {
            $this->replaceExifData($fileSecurityDTO->getFile());
        }

        return true;
    }

    /**
     * @throws \ImagickException
     */
    public function replaceExifData(\SplFileInfo|UploadedFile $file): void
    {
        $filePath = $file->getRealPath();
        $img      = new \Imagick(realpath($filePath));

        $profiles = $img->getImageProfiles('icc', true);

        $img->stripImage();

        if (!empty($profiles)) {
            $img->profileImage('icc', $profiles['icc']);
        }

        if ($file->getMimeType() === 'image/gif') {
            $img = $img->coalesceImages();
            $img->writeImages($file->getRealPath(), true);
        } else {
            $img->writeImage($file->getRealPath());
        }

        $img->destroy();
    }
}
