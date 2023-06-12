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

    public function needToBeCorrection()
    {
        return in_array($this, [self::File, self::Descriptive, self::Repository]);
    }

    public function isMultiChoice()
    {
        return $this == self::MultiChoice;
    }

    public function isDescriptive()
    {
        return $this == self::Descriptive;
    }

    public function isLikert()
    {
        return $this == self::Likert;
    }

    public function isRepository()
    {
        return $this == self::Repository;
    }

    public function isFile()
    {
        return $this == self::File;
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

    public function toIcon()
    {
        return match ($this) {
            self::MultiChoice => 'si-list-unordered-3',
            self::Descriptive => 'si-comment-2-text',
            self::Likert => 'si-star',
            self::Repository => 'si-git',
            self::File => 'si-file-download',
        };
    }
}
