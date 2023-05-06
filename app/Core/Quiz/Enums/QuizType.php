<?php

namespace App\Core\Quiz\Enums;

enum QuizType: string
{
    case MultiChoice = 'multi_choice';
    case Descriptive = 'descriptive';
    case Hybrid = 'hybrid';

    public function toPersian()
    {
        return match ($this) {
            self::MultiChoice => 'چند گزینه ای',
            self::Descriptive => 'تشریحی',
            self::Hybrid => 'ترکیبی',
        };
    }
}
