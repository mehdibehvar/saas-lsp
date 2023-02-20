<?php

namespace App\Modules\Survey\Enums;

enum SurveyAnswersheetType: int
{
    case InProgress = 0;
    case SurveyComplete = 1;
    case QuizFailed = 2;
    case QuizPassed = 3;
    case Expired = 4;

    public function toPersian(): string
    {
        return match ($this) {
            SurveyAnswersheetType::InProgress => 'در حال انجام',
            SurveyAnswersheetType::SurveyComplete => 'پایان پرسشنامه',
            SurveyAnswersheetType::QuizFailed => 'مردودی امتحان',
            SurveyAnswersheetType::QuizPassed => 'قبولی امتحان',
            SurveyAnswersheetType::Expired => 'منقضی شده',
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
