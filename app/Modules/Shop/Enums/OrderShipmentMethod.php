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

namespace App\Modules\Shop\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum OrderShipmentMethod: string
{
    use EnumHasPersianListTrait;

    case Sefareshi = 'sefareshi';
    case Pishtaz   = 'pishtaz';
    case Tipax     = 'tipax';
    case Peik      = 'peik';
    case Insite    = 'insite';

    public function toPersian()
    {
        return match ($this) {
            self::Sefareshi => 'پست سفارشی',
            self::Pishtaz   => 'پست پیشتاز',
            self::Tipax     => 'تیپاکس',
            self::Peik      => 'پیک',
            self::Insite    => 'در محل',
        };
    }

    public static function list(): array
    {
        $list = [];
        foreach (self::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
