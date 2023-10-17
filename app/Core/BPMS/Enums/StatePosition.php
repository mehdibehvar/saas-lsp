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

    public function color()
    {
        return match ($this) {
            self::Start => 'secondary',
            self::Middle => 'primary',
            self::FinalSuccess => 'success',
            self::FinalFailed => 'danger',
            self::FinalClosed => 'secondary-50',
        };
    }

    public function textColor()
    {
        return "text-{$this->color()}";
    }

    public function bgColor()
    {
        return "bg-{$this->color()}";
    }
}
