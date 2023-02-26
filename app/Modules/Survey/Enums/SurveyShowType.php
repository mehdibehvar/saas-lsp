<?php

namespace App\Modules\Survey\Enums;

enum SurveyShowType: int
{
    case SingleShow = 1;
    case MassShow = 2;

    public function toPersian(): string
    {
        return match ($this) {
            SurveyShowType::SingleShow => 'نمایش تکی',
            SurveyShowType::MassShow => 'نمایش دسته جمعی',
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
