<?php

namespace App\Modules\LMS\Assessment\Enums;

enum CertificationAssessmentSteps: int
{
    case Intro = 0;
    case Quiz1 = 1;
    case Quiz2 = 2;
    case Quiz3 = 3;
    case Quiz4 = 4;
    case Kata1 = 5;
    case Interview1 = 6;
    case Certification = 7;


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

    public static function casesWithName(): array
    {
        $items = [];
        $cases = self::cases();

        foreach ($cases as $case) {
            $items[]= [
                'id' => $case->value,
                'label' => $case->name,
            ];
        }

        return $items;
    }
}
