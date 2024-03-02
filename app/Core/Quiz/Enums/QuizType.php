<?php

namespace App\Core\Quiz\Enums;

enum QuizType: string
{
    case Hybrid = 'hybrid';
    case MultiChoice = 'multi_choice';
    case Descriptive = 'descriptive';

    public function toPersian(): string
    {
        return match ($this) {
            self::MultiChoice => 'چند گزینه ای',
            self::Descriptive => 'تشریحی',
            self::Hybrid => 'ترکیبی',
        };
    }
}
