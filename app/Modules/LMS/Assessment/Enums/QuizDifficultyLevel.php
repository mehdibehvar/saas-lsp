<?php

namespace App\Modules\LMS\Assessment\Enums;

enum QuizDifficultyLevel: string
{
    case Easy = 'Easy';
    case Normal = 'Normal';
    case Hard = 'Hard';
    case Challenging = 'Challenging';

    public function toPersian(): string
    {
        return match ($this) {
            self::Easy => 'آسان', // 1
            self::Normal => 'نرمال', // 2
            self::Hard => 'سخت', // 3
            self::Challenging => 'چالش' // 5
        };
    }

    public function mark(): int
    {
        return match ($this) {
            self::Easy => 1,
            self::Normal => 2,
            self::Hard => 3,
            self::Challenging => 5
        };
    }

    public function answerSeconds(): int
    {
        return match ($this) {
            self::Easy => 45,
            self::Normal => 60,
            self::Hard => 90,
            self::Challenging => 120
        };
    }
}
