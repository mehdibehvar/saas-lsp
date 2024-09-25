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

namespace App\Core\Media\Services\Security\Validators;

use App\Core\Media\DTOs\FileSecurityDTO;
use App\Core\Media\Enums\MediaTypeEnum;
use App\Core\Media\Services\Contracts\Security\Validators\GenerateByImagickValidatorService;
use App\Core\Media\Utilities\MimeTypeManager;

class GenerateByImagickValidator implements GenerateByImagickValidatorService
{
    /**
     * Regenerate By Imagick.
     *
     * @throws \Exception
     */
    public function handle(FileSecurityDTO $fileSecurityDTO): void
    {
        if (MediaTypeEnum::IMAGE === MimeTypeManager::getMediaType($fileSecurityDTO->getFile())
            && !\in_array($fileSecurityDTO->getFile()->getMimeType(), ['image/svg', 'image/svg+xml'], true)
        ) {
            $this->regenerateImage($fileSecurityDTO->getFile());
        }
    }

    /**
     * @param mixed $file
     *
     * @throws \ImagickException
     */
    private function regenerateImage($file): void
    {
        $image = new \Imagick($file->getRealPath());

        if ($file->getMimeType() === 'image/gif') {
            $image = $image->coalesceImages();
            $image->writeImages($file->getRealPath(), true);
        } else {
            $image->writeImage($file->getRealPath());
        }

        $image->destroy();
    }
}
