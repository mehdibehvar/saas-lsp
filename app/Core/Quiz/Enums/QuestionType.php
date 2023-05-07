<?php

namespace App\Core\Quiz\Enums;

enum QuestionType: string
{
    case MultiChoice = 'multi_choice';
    case Descriptive = 'descriptive';
    case Likert = 'likert';
    case Repository = 'repository';
    case File = 'file';

    public function toPersian()
    {
        return match ($this) {
            self::MultiChoice => 'چند گزینه ای',
            self::Descriptive => 'تشریحی',
            self::Likert => 'لیکرت',
            self::Repository => 'ریپازیتوری',
            self::File => 'فایل',
        };
    }
}
