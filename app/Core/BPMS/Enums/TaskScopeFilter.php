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

namespace App\Core\BPMS\Enums;

enum TaskScopeFilter: string
{
    case ALL     = 'all';
    case TODAY   = 'today';
    case YESTERDAY_AND_TODAY   = 'yesterday_and_today';
    case YESTERDAY_AND_TODAY_AND_TOMORROW   = 'yesterday_and_today_and_tomorrow';
    case LAST_SEVEN_DAYS   = 'last_seven_days';
    case DELAYED = 'delayed';

    public function toPersian(): string
    {
        return match ($this) {
            self::ALL     => 'همه تسک‌ها',
            self::TODAY   => 'تسک‌های امروز',
            self::YESTERDAY_AND_TODAY => 'تسک‌های دیروز و امروز',
            self::YESTERDAY_AND_TODAY_AND_TOMORROW => 'تسک‌های دیروز، امروز و فردا',
            self::LAST_SEVEN_DAYS => 'تسک‌های ۷ روز اخیر',
            self::DELAYED => 'عقب افتاده‌ها',
        };
    }
}
