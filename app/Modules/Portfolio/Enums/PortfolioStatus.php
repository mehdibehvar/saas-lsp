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

namespace App\Modules\Portfolio\Enums;

enum PortfolioStatus: int
{
    case NotStartedYet = 1;
    case InProgress    = 2;
    case Completed     = 3;
    case Cancelled     = 4;

    public function toPersian(): string
    {
        return match ($this) {
            self::NotStartedYet => 'شروع نشده',
            self::InProgress    => 'در حال انجام',
            self::Completed     => 'تکمیل شده',
            self::Cancelled     => 'لغو شده',
        };
    }
}
