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
use App\Core\Media\Services\Contracts\Security\Cleaners\ExifDataCleanerService;
use App\Core\Media\Services\Contracts\Security\Cleaners\RandomPixelCleanerService;
use App\Core\Media\Services\Contracts\Security\Cleaners\SVGCleanerService;
use App\Core\Media\Services\Contracts\Security\FileSecurityCleanerServiceContract;

class FileSecurityCleanerService implements FileSecurityCleanerServiceContract
{
    public function __construct(
        private readonly FileSecurityDTO $fileSecurityDTO
    ) {
    }

    public function clearExifData(): FileSecurityCleanerServiceContract
    {
        resolve(ExifDataCleanerService::class)->handle($this->fileSecurityDTO);

        return $this;
    }

    public function clearSVG(): FileSecurityCleanerServiceContract
    {
        resolve(SVGCleanerService::class)->handle($this->fileSecurityDTO);

        return $this;
    }

    public function randomPixel(): FileSecurityCleanerServiceContract
    {
        resolve(RandomPixelCleanerService::class)->handle($this->fileSecurityDTO);

        return $this;
    }
}
