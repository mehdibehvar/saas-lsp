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
use App\Core\Media\Exceptions\MediaSecurityExceptions;
use App\Core\Media\Services\Contracts\Security\Validators\GetImageSizeValidatorService;
use App\Core\Media\Utilities\MimeTypeManager;
use Symfony\Component\HttpFoundation\Response;

class GetImageSizeValidator implements GetImageSizeValidatorService
{
    /**
     * Check if php getimagesize function can read the file.
     *
     * @throws \Exception
     */
    public function handle(FileSecurityDTO $fileSecurityDTO): bool
    {
        // Check if file is image type
        if (MediaTypeEnum::IMAGE === MimeTypeManager::getMediaType($fileSecurityDTO->getFile())) {
            if (!\in_array($fileSecurityDTO->getFile()->getMimeType(), ['image/svg', 'image/svg+xml'], true)) {
                $imageSize = getimagesize($fileSecurityDTO->getFilePath());

                if (false === $imageSize) {
                    throw new MediaSecurityExceptions('فایل ارسال شده از نوع تصویر نمیباشد.', Response::HTTP_BAD_REQUEST);
                }
            }
        }

        return true;
    }
}
