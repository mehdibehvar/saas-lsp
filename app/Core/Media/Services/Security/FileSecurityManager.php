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

namespace App\Core\Media\Services\Security;

use App\Core\Media\DTOs\FileSecurityDTO;
use App\Core\Media\Enums\AMWScannerFlagEnum;
use App\Core\Media\Enums\FileSecurityTypeEnum;
use App\Core\Media\Services\Contracts\Security\FileSecurityCleanerServiceContract;
use App\Core\Media\Services\Contracts\Security\FileSecurityManagerContract;
use App\Core\Media\Services\Contracts\Security\FileSecurityValidatorServiceContract;
use App\Core\Media\Utilities\MediaTimeLogger;

class FileSecurityManager implements FileSecurityManagerContract
{
    public function __construct(
        private readonly FileSecurityDTO $fileSecurityDTO
    ) {
    }

    public function validator(): FileSecurityValidatorServiceContract
    {
        return new FileSecurityValidatorService($this->fileSecurityDTO);
    }

    public function cleaner(): FileSecurityCleanerServiceContract
    {
        return new FileSecurityCleanerService($this->fileSecurityDTO);
    }

    public function runDefault(): void
    {
        $mediaTimeLogger = MediaTimeLogger::getInstance();
        $mediaTimeLogger->start('FileSecurityManager::runDefault');
        $securities = [
            'is-uploaded-file' => [
                'type' => FileSecurityTypeEnum::VALIDATOR->value,
                'method' => 'isUploadedFile',
                'options' => null,
            ],
            'amw-scanner' => [
                'type' => FileSecurityTypeEnum::VALIDATOR->value,
                'method' => 'amwScanner',
                'options' => [
                    AMWScannerFlagEnum::AUTO_DELETE->value,
                ],
            ],
            'double-extension' => [
                'type' => FileSecurityTypeEnum::VALIDATOR->value,
                'method' => 'doubleExtension',
                'options' => null,
            ],
            'image-size' => [
                'type' => FileSecurityTypeEnum::VALIDATOR->value,
                'method' => 'getImageSize',
                'options' => null,
            ],
            'magic-type' => [
                'type' => FileSecurityTypeEnum::VALIDATOR->value,
                'method' => 'checkMagicType',
                'options' => null,
            ],
            'generate-by-imagick' => [
                'type' => FileSecurityTypeEnum::VALIDATOR->value,
                'method' => 'generateByImagick',
                'options' => null,
            ],
            'convert-to-pbm' => [
                'type' => FileSecurityTypeEnum::VALIDATOR->value,
                'method' => 'convertToPBM',
                'options' => null,
            ],
            'null-byte-in-file-name' => [
                'type' => FileSecurityTypeEnum::VALIDATOR->value,
                'method' => 'nullByteInFileName',
                'options' => null,
            ],
            'random-pixel' => [
                'type' => FileSecurityTypeEnum::CLEANER->value,
                'method' => 'randomPixel',
                'options' => null,
            ],
            'exif-data' => [
                'type' => FileSecurityTypeEnum::CLEANER->value,
                'method' => 'clearExifData',
                'options' => null,
            ],
            'svg' => [
                'type' => FileSecurityTypeEnum::CLEANER->value,
                'method' => 'clearSVG',
                'options' => null,
            ],
        ];

        foreach ($securities as $configKey => $security) {
            if (config("media.validators.$configKey.enable")) {
                $this->{$security['type']}()->{$security['method']}($security['options']);
            }
        }
        $mediaTimeLogger->finish('FileSecurityManager::runDefault');
    }
}
