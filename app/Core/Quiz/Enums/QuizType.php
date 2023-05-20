<?php

namespace App\Core\Quiz\Enums;

enum QuizType: string
{
    case Hybrid = 'hybrid';
    case MultiChoice = 'multi_choice';
    case Descriptive = 'descriptive';

    public static function fitEntityType(string $entityType): self
    {
        return match ($entityType) {
            'Persona' => self::MultiChoice,
            'Section', 'ProductItem' => self::Hybrid,
        };
    }

    public function toPersian()
    {
        return match ($this) {
            self::MultiChoice => 'چند گزینه ای',
            self::Descriptive => 'تشریحی',
            self::Hybrid => 'ترکیبی',
        };
    }
}
