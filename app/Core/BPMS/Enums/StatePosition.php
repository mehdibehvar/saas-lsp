<?php

namespace App\Core\BPMS\Enums;

enum StatePosition: string
{
    case Start = 'start';
    case Middle = 'middle';
    case FinalSuccess = 'final-success';
    case FinalFailed = 'final-failed';
    case FinalClosed = 'final-closed';

    public function isStart()
    {
        return $this == self::Start;
    }

    public function isFinal()
    {
        return str_contains($this->value, 'final');
    }

    public function toPersian()
    {
        return match ($this) {
            self::Start => 'آغازین',
            self::Middle => 'میانی',
            self::FinalSuccess => 'پایانی موفق',
            self::FinalFailed => 'پایانی ناموفق',
            self::FinalClosed => 'بسته شده',
        };
    }

    public function toClass()
    {
        return match ($this) {
            self::Start => 'text-secondary',
            self::Middle => 'text-primary',
            self::FinalSuccess => 'text-success',
            self::FinalFailed => 'text-danger',
            self::FinalClosed => 'text-secondary-50',
        };
    }
}
