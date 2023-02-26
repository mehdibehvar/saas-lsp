<?php

namespace App\Modules\Survey\Enums;

enum SurveyType: int
{
    case SmartForm = 0;
    case Quiz = 1;
    case SimpleForm = 2;

    public function toPersian(): string
    {
        return match ($this) {
            SurveyType::SmartForm => 'فرم هوشمند',
            SurveyType::Quiz => 'آزمون',
            SurveyType::SimpleForm => 'فرم ساده',
        };
    }

    public function toEnglish(): string
    {
        return match ($this) {
            SurveyType::SmartForm => 'smart_form',
            SurveyType::Quiz => 'quiz',
            SurveyType::SimpleForm => 'simple_form',
        };
    }

    public function toIcon(): string
    {
        return match ($this) {
            SurveyType::SmartForm, SurveyType::SimpleForm => 'si-comment-text text-primary-70',
            SurveyType::Quiz => 'si-comment-2-question text-success-70',
        };
    }

    public function toInt()
    {
        return match ($this) {
            SurveyType::SmartForm => 0,
            SurveyType::Quiz => 1,
            SurveyType::SimpleForm => 2,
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

    public static function getQueryString(string $value): int
    {
        switch ($value) {
            case self::SmartForm->toEnglish():
                return self::SmartForm->value;
                break;
            case self::Quiz->toEnglish():
                return self::Quiz->value;
                break;
            case self::SimpleForm->toEnglish():
                return self::SimpleForm->value;
                break;
            default:
                return self::getKey($value);
        }
    }
}
