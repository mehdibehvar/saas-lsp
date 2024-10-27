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

namespace App\Core\BPMS\Services\OwnerConflictResolution\Exceptions;

use App\Core\General\Contracts\Exceptions\TechnicalException;

class CallConflictException extends TechnicalException
{
    public static function progressBarException(): self
    {
        return new self('Progress bar is not initialized or not in CLI mode');
    }

    public static function invalidData()
    {
        return new self("Data object must have 'owner_ids' property");
    }
}
