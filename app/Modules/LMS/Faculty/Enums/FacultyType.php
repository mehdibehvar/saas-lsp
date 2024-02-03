<?php

namespace App\Modules\LMS\Faculty\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum FacultyType: int
{
    use EnumHasPersianListTrait;

    case Teacher = 1;
    case Assistant = 2;
    case Mentor = 3;

    public function toPersian(): string
    {
        return match($this){
            self::Teacher => 'مدرس',
            self::Assistant => 'دستیار مدرس',
            self::Mentor => 'منتور',
        };
    }

    public static function migrationComment(): string
    {
        return implode('; ', array_map(fn ($case) => "{$case->value} => {$case->name}", static::cases()));
    }

    public static function tryFromName(string $name)
    {
        $enumClass = __CLASS__;
        $constName = $enumClass . '::' . ucfirst($name);

        return is_subclass_of($enumClass, \BackedEnum::class) && defined($constName)
            ? constant($constName)
            : null;
    }
}
