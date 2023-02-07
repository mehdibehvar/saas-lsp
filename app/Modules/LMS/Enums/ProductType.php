<?php

namespace Modules\LMS\Enums;

enum ProductType: int
{
    case ExpertCourse = 1;
    case Webinar = 2;
    case Live = 3;
    case Assessment = 4;
    case Contest = 5;
    case MiniCourse = 6;
    case Channel = 7;

    public function toPersian(): string
    {
        return match ($this) {
            self::ExpertCourse => 'دوره جامع، ترمی',
            self::Webinar => 'وبینار',
            self::Live => 'لایو',
            self::Assessment => 'ارزیابی',
            self::Contest => 'مسابقه',
            self::MiniCourse => 'دوره کوتاه',
            self::Channel => 'کانال',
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
