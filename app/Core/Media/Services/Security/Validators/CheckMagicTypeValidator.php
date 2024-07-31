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
use App\Core\Media\Exceptions\MediaSecurityExceptions;
use App\Core\Media\Services\Contracts\Security\Validators\CheckMagicTypeValidatorService;
use Symfony\Component\HttpFoundation\Response;

class CheckMagicTypeValidator implements CheckMagicTypeValidatorService
{
    /**
     * Reject file if magic byte != mime type.
     *
     * @throws \Exception
     */
    public function handle(FileSecurityDTO $fileSecurityDTO): void
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $fileSecurityDTO->getTmpFilePath());
        finfo_close($finfo);
        $magicType = $fileSecurityDTO->getFile()->getClientMimeType();

        if (! $this->isSafeFileMimeType($mimeType, $magicType)) {
            throw MediaSecurityExceptions::fileIsNotSafe('Code: Magic type');
        }
    }

    private function isSafeFileMimeType(string $mimeType, string $magicType): bool
    {
        $zipMimeTypes = ['application/x-zip-compressed', 'application/zip'];
        if (
            in_array($mimeType, $zipMimeTypes)
            && in_array($magicType, $zipMimeTypes)
        ) {
            return true;
        }

        $rarMimeTypes = ['application/rar', 'application/x-rar', 'application/x-rar-compressed', 'application/x-compressed'];
        if (
            in_array($mimeType, $rarMimeTypes)
            && in_array($magicType, $rarMimeTypes)
        ) {
            return true;
        }

        return $mimeType === $magicType;
    }
}
