<?php

namespace App\Core\User\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ResumeLevel: string
{
    use EnumHasPersianListTrait;

    case Junior = 'junior';
    case Medior = 'medior';
    case Senior = 'senior';

    public function toPersian(): string
    {
        return match ($this) {
            self::Junior => 'جونیور',
            self::Medior => 'مدیور',
            self::Senior => 'سنیور',
        };
    }
}
