<?php

namespace Modules\LMS\Enums;

enum ProductAccessType: int
{
    case Subscriber = 1;
    case Private = 2;
    case Organization = 3;
    case Interview = 4;

    public function toPersian(): string
    {
        return match ($this) {
            self::Subscriber => 'خریداران محصول',
            self::Private => 'خصوصی',
            self::Organization => 'درون سازمانی',
            self::Interview => 'قبول شدگان مصاحبه',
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
