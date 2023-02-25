<?php

namespace App\Modules\LMS\Faculty\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum Level: string
{
    use EnumHasPersianListTrait;

    case JUNIOR = 'junior';
    case MEDIOR = 'medior';
    case SENIOR = 'senior';

    public function toPersian(): string
    {
        return match ($this) {
            self::JUNIOR => 'جونیور',
            self::MEDIOR => 'مدیور',
            self::SENIOR => 'سنیور',
        };
    }
}
