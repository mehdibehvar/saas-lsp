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

enum ProductStatus: string
{
    use EnumHasPersianListTrait;

    case Draft  = 'draft';
    case OnSale = 'onsale';
    case Hide   = 'hide';

    public function toPersian()
    {
        return match ($this) {
            self::Draft  => 'پیش نویس',
            self::OnSale => 'در حال فروش',
            self::Hide   => 'مخفی',
        };
    }

    public static function persianListWithLabelValues(): array
    {
        $persianList = [];
        foreach (self::cases() as $case) {
            $persianList[] = [
                'value' => $case->value,
                'label' => $case->toPersian(),
            ];
        }

        return $persianList;
    }
}
