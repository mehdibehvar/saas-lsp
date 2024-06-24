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
use App\Core\Media\Services\Contracts\Security\FileSecurityManagerContract;
use Illuminate\Support\Facades\Facade;

/**
 * @method static FileSecurityManagerContract setFile(FileSecurityDTO $fileSecurityDTO)
 */
class FileSecurity extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'file.security';
    }
}
