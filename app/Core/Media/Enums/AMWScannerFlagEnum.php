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

namespace App\Core\Media\Enums;

enum AMWScannerFlagEnum: string
{
    case AUTO_DELETE     = '--auto-delete';
    case AUTO_CLEAN      = '--auto-clean';
    case AUTO_QUARANTINE = '--auto-quarantine';
    case AUTO_SKIP       = '--auto-skip';
    case AUTO_WHITELIST  = '--auto-whitelist';

    public static function getValues(): array
    {
        return collect(self::cases())->map(static fn ($case) => $case->value)->toArray();
    }
}
