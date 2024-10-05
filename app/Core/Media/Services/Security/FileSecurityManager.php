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
use App\Core\Media\Services\Contracts\Security\FileSecurityCleanerServiceContract;
use App\Core\Media\Services\Contracts\Security\FileSecurityManagerContract;
use App\Core\Media\Services\Contracts\Security\FileSecurityValidatorServiceContract;
use App\Core\Media\Utilities\Contracts\MediaTimeLoggerService;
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
        $this->validator()
            ->isUploadedFile()
            ->amwScanner([
                AMWScannerFlagEnum::AUTO_DELETE->value,
            ])
            ->doubleExtension()
            ->getImageSize()
            ->checkMagicType()
            ->generateByImagick()
//            ->convertToPBM()
            ->nullByteInFileName()
        ;

        $mediaTimeLogger->finish('FileSecurityManager::runDefault');

        $mediaTimeLogger->start('FileSecurityManager::cleaner');
        $cleaners = [
            'random-pixel' => 'randomPixel',
            'exif-data' => 'clearExifData',
            'svg' => 'clearSVG',
        ];

        foreach ($cleaners as $configKey => $method) {
            if (config("media.cleaners.$configKey.enable")) {
                $this->cleaner()->$method();
            }
        }

        $mediaTimeLogger->finish('FileSecurityManager::cleaner');
    }
}
