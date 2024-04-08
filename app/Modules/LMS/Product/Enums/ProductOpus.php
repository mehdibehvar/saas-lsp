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

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumCasesWithName;
use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductOpus: int
{
    use EnumCasesWithName;
    use EnumHasPersianListTrait;

    case Pending  = 0;
    case Reviewed = 1;

    public function toPersian(): string
    {
        return match ($this) {
            self::Pending  => 'انتظار',
            self::Reviewed => 'بررسی شده',
        };
    }
}
