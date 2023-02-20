<?php

namespace App\Modules\Survey\Enums;

enum SurveyType: int
{
    case Survey = 0;
    case Quiz = 1;

    public function toPersian(): string
    {
        return match ($this) {
            SurveyType::Survey => 'پرسشنامه',
            SurveyType::Quiz => 'کوییز',
        };
    }

    public function toEnglish(): string
    {
        return match ($this) {
            SurveyType::Survey => 'survey',
            SurveyType::Quiz => 'quiz',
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
            $list[$case->value] = $case->toEnglish();
        }
        return $list;
    }
}
