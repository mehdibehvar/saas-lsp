<?php

namespace App\Modules\LMS\Assessment\Enums;

enum KataDifficultyLevel: string
{
    case Easy = 'Easy';
    case Normal = 'Normal';
    case Hard = 'Hard';
    case Challenging = 'Challenging';

    public function toPersian(): string
    {
        return match ($this) {
            self::Easy => 'ساده',
            self::Normal => 'متوسط',
            self::Hard => 'سخت',
            self::Challenging => 'چالشی'
        };
    }
}
