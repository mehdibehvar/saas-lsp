<?php

namespace App\Modules\Survey\Enums;

enum SurveyType: string
{
    case Survey = 'survey';
    case Quiz = 'quiz';

    public function toPersian(): string
    {
        return match ($this) {
            SurveyType::Survey => 'پرسشنامه',
            SurveyType::Quiz => 'کوییز',
        };
    }

    public function toInt()
    {
        return match ($this) {
            SurveyType::Survey => 0,
            SurveyType::Quiz => 1,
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
