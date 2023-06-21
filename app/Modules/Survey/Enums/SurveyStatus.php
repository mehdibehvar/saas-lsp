<?php

namespace App\Modules\Survey\Enums;

enum SurveyStatus: int
{
    case Draft = 0;
    case Published = 1;
    case Inactive = 2;

    public function toPersian(): string
    {
        return match ($this) {
            SurveyStatus::Draft => 'پیش نویس',
            SurveyStatus::Published => 'منتشر شده',
            SurveyStatus::Inactive => 'غیرفعال',
        };
    }

    public static function list(): array
    {
        $list = [];
        foreach (self::cases() as $case) {
            $list[$case->value] = $case->toPersian();
        }

        return $list;
    }
}
