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

namespace App\Core\Brand\Enums;

use App\Core\General\Contracts\EnumCasesWithName;

enum BrandSupervisorType: int
{
    use EnumCasesWithName;
    case BrandManager                 = 1;
    case EducationManager             = 2;
    case EducationalSupervisor        = 3;
    case Guide                        = 4;

    public function toPersian(): string
    {
        return match ($this) {
            self::BrandManager                 => 'مدیر برند',
            self::EducationManager             => 'مدیر آموزش',
            self::EducationalSupervisor        => 'ناظر آموزشی',
            self::Guide                        => 'راهنما',
        };
    }
}
