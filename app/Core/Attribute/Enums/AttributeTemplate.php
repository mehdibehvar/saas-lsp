<?php

declare(strict_types=1);

namespace App\Core\Attribute\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum AttributeTemplate: string
{
    use EnumHasPersianListTrait;

    case Attribute = 'attribute';
    case Additive = 'additive';

    public function toPersian(): string
    {
        return match ($this) {
            self::Attribute => 'ویژگی',
            self::Additive => 'افزودنی',
        };
    }
}
