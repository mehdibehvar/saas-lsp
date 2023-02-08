<?php

namespace Modules\LMS\Enums;

enum ProductStatus: int
{
    case Draft = 1;
    case Presale = 2;
    case InProgress = 3;
    case Completed = 4;
    case Archived = 6;

    public function toPersian(): string
    {
        return match ($this) {
            self::Draft => 'پیش نویس',
            self::Presale => 'قبل فروش',
            self::InProgress => 'در حال آماده سازی',
            self::Completed => 'تکمیل شده',
            self::Archived => 'آرشیو شده',
        };
    }

    public static function persianList(): array
    {
        $persianList = [];
        foreach (self::cases() as $case) {
            $persianList[$case->value] = $case->toPersian();
        }

        return $persianList;
    }
}
