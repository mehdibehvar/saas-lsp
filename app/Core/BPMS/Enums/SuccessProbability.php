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

use App\Core\Media\Enums\MediaDefaultsEnum;

enum SuccessProbability: int
{
    case VeryLow  = 1;
    case Low      = 2;
    case Middle   = 3;
    case High     = 4;
    case VeryHigh = 5;

    public function toPersian()
    {
        return match ($this) {
            self::VeryLow  => 'به هیچ وجه',
            self::Low      => 'فکر نمی کنم',
            self::Middle   => 'احتمالش هست',
            self::High     => 'نسبتاٌ زیاد',
            self::VeryHigh => 'خیلی زیاد',
        };
    }

    public function toClass()
    {
        return match ($this) {
            self::VeryLow  => 'danger-70',
            self::Low      => 'warning-70',
            self::Middle   => 'secondary-70',
            self::High     => 'primary-70',
            self::VeryHigh => 'success-70',
        };
    }

    public function toImage()
    {
        return match ($this) {
            self::VeryLow  => MediaDefaultsEnum::ICON_ANGRY,
            self::Low      => MediaDefaultsEnum::ICON_BAD,
            self::Middle   => MediaDefaultsEnum::ICON_MEH,
            self::High     => MediaDefaultsEnum::ICON_SMILE,
            self::VeryHigh => MediaDefaultsEnum::ICON_HEARTS,
        };
    }
}
