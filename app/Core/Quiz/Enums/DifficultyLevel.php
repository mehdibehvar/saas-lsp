<?php

namespace App\Core\Quiz\Enums;

enum DifficultyLevel: string
{
    case Easy = 'easy';
    case Normal = 'normal';
    case Hard = 'hard';
    case Challenging = 'challenging';

    public function toPersian()
    {
        return match ($this) {
            self::Easy => 'آسان',
            self::Normal => 'متوسط',
            self::Hard => 'سخت',
            self::Challenging => 'چالشی',
        };
    }
}
