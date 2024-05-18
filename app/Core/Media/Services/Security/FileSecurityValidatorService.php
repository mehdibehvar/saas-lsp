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
use App\Core\Media\Services\Contracts\Security\FileSecurityValidatorServiceContract;
use App\Core\Media\Services\Contracts\Security\Validators\AMWScannerValidatorService;
use App\Core\Media\Services\Contracts\Security\Validators\CheckMagicTypeValidatorService;
use App\Core\Media\Services\Contracts\Security\Validators\ConvertToPBMValidatorService;
use App\Core\Media\Services\Contracts\Security\Validators\DoubleExtensionValidatorService;
use App\Core\Media\Services\Contracts\Security\Validators\GenerateByImagickValidatorService;
use App\Core\Media\Services\Contracts\Security\Validators\GetImageSizeValidatorService;
use App\Core\Media\Services\Contracts\Security\Validators\IsUploadedFileValidatorService;
use App\Core\Media\Services\Contracts\Security\Validators\NullByteInFileNameValidatorService;

class FileSecurityValidatorService implements FileSecurityValidatorServiceContract
{
    public function __construct(
        private readonly FileSecurityDTO $fileSecurityDTO
    ) {
    }

    public function isUploadedFile(): FileSecurityValidatorServiceContract
    {
        resolve(IsUploadedFileValidatorService::class)->handle($this->fileSecurityDTO);

        return $this;
    }

    public function amwScanner(array $options = []): FileSecurityValidatorServiceContract
    {
        resolve(AMWScannerValidatorService::class)->handle($this->fileSecurityDTO, $options);

        return $this;
    }

    public function doubleExtension(): FileSecurityValidatorServiceContract
    {
        resolve(DoubleExtensionValidatorService::class)->handle($this->fileSecurityDTO);

        return $this;
    }

    public function getImageSize(): FileSecurityValidatorServiceContract
    {
        resolve(GetImageSizeValidatorService::class)->handle($this->fileSecurityDTO);

        return $this;
    }

    public function checkMagicType(): FileSecurityValidatorServiceContract
    {
        resolve(CheckMagicTypeValidatorService::class)->handle($this->fileSecurityDTO);

        return $this;
    }

    public function nullByteInFileName(): FileSecurityValidatorServiceContract
    {
        resolve(NullByteInFileNameValidatorService::class)->handle($this->fileSecurityDTO);

        return $this;
    }

    public function generateByImagick(): FileSecurityValidatorServiceContract
    {
        resolve(GenerateByImagickValidatorService::class)->handle($this->fileSecurityDTO);

        return $this;
    }

    public function convertToPBM(): FileSecurityValidatorServiceContract
    {
        resolve(ConvertToPBMValidatorService::class)->handle($this->fileSecurityDTO);

        return $this;
    }
}
