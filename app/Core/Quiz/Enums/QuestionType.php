<?php

namespace App\Core\Quiz\Enums;

enum QuestionType: string
{
    case MultiChoice = 'multi_choice';
    case Descriptive = 'descriptive';
    case Likert = 'likert';
    case Repository = 'repository';
    case File = 'file';

    public static function items(QuizType $quizType): array
    {
        return match ($quizType) {
            QuizType::Hybrid => self::cases(),
            QuizType::Descriptive => [self::Repository, self::File, self::Descriptive],
            QuizType::MultiChoice => [self::MultiChoice, self::Likert],
        };
    }

    public function isMultiChoice()
    {
        return $this == self::MultiChoice;
    }

    public function toPersian()
    {
        return match ($this) {
            self::MultiChoice => 'چند گزینه ای',
            self::Descriptive => 'تشریحی',
            self::Likert => 'طیفی',
            self::Repository => 'ریپازیتوری',
            self::File => 'فایل',
        };
    }
}
