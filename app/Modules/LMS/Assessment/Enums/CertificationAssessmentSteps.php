<?php

namespace App\Modules\LMS\Assessment\Enums;

enum CertificationAssessmentSteps: int
{
    /*case INTRO = 0;
    case QUIZ_1 = 1;
    case QUIZ_2 = 2;
    case QUIZ_3 = 3;
    case QUIZ_4 = 4;
    case KATA_1 = 5;
    case INTERVIEW_1 = 6;
    case CERTIFICATION = 7;*/


    public static function nextStep($value): int
    {
        $currentValue = self::tryFrom($value);
        if (isset(self::cases()[$currentValue->value + 1])) {
            return $currentValue->value + 1;
        }

        throw new \InvalidArgumentException('گام بعدی وجود ندارد.');
    }

    public static function getEnglishNameOfStep(int $step): string
    {
        $key = self::tryFrom($step)->value;

        return strtolower(substr($key, 0, strpos($key, '_')));
    }
}
