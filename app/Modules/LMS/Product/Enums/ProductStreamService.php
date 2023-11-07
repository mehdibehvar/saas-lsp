<?php

namespace App\Modules\LMS\Product\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ProductStreamService: int
{
    use EnumHasPersianListTrait;

    case OriginalVideo = 10;
    case Kavimo = 20;
    case Arvan = 30;

    public function toPersian(): string
    {
        return match ($this) {
            self::OriginalVideo => 'ویدیو خام در هاست دانلود',
            self::Kavimo => 'کاویمو',
            self::Arvan => 'ابر آروان',
        };
    }

    public static function nameToPersian(string $name): string
    {
        return match (strtolower($name)) {
            strtolower(self::OriginalVideo->name) => 'ویدیو خام در هاست دانلود',
            strtolower(self::Kavimo->name) => 'کاویمو',
            strtolower(self::Arvan->name) => 'ابر آروان',
        };
    }

    public static function nameToValue(string $name): string
    {
        return match (strtolower($name)) {
            strtolower(self::OriginalVideo->name) => self::OriginalVideo->value,
            strtolower(self::Kavimo->name) => self::Kavimo->value,
            strtolower(self::Arvan->name) => self::Arvan->value,
        };
    }
}
