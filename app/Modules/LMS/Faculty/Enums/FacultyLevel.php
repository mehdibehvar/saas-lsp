<?php

namespace App\Modules\LMS\Faculty\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum FacultyLevel: int
{
    use EnumHasPersianListTrait;

    case Junior = 1;
    case Medior = 2;
    case Senior = 3;

    public function toPersian(): string
    {
        return match ($this) {
            self::Junior => 'جونیور',
            self::Medior => 'مدیور',
            self::Senior => 'سنیور',
        };
    }

    public static function migrationComment(): string
    {
        return implode('; ', array_map(fn ($case) => "{$case->value} => {$case->name}", static::cases()));
    }
}
