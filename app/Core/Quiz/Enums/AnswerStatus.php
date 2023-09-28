<?php

namespace App\Core\Quiz\Enums;

enum AnswerStatus: string
{
    case Pending = 'pending';
    case Correct = 'correct';
    case Incorrect = 'incorrect';

    case Survey = 'survey';
    case SemiCorrect = 'semi-correct';

    public function toPersian()
    {
        return match ($this) {
            self::Pending => 'درحال بررسی',
            self::Correct => 'صحیح',
            self::Incorrect => 'غلط',
            self::Survey => 'نظرسنجی',
            self::SemiCorrect => 'نیمه صحیح',
        };
    }

    public function toClass()
    {
        return match ($this) {
            self::Pending => 'text-warning',
            self::Correct => 'text-success',
            self::SemiCorrect => 'text-success-70',
            self::Incorrect => 'text-danger',
            self::Survey => 'text-secondary',
        };
    }

    public function isPending()
    {
        return $this == self::Pending;
    }
    public function isCorrect()
    {
        return $this == self::Correct;
    }
    public function isIncorrect()
    {
        return $this == self::Incorrect;
    }
}
