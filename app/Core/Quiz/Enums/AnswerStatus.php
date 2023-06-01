<?php

namespace App\Core\Quiz\Enums;

enum AnswerStatus: string
{
    case Pending = 'pending';
    case Correct = 'correct';
    case Incorrect = 'incorrect';

    case Survey = 'survey';

    public function toPersian()
    {
        return match ($this) {
            self::Pending => 'درحال بررسی',
            self::Correct => 'صحیح',
            self::Incorrect => 'غلط',
            self::Survey => 'نظرسنجی',
        };
    }

    public function toClass()
    {
        return match ($this) {
            self::Pending => 'text-warning',
            self::Correct => 'text-success',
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
