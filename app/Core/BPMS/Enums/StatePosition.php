<?php

namespace App\Core\BPMS\Enums;

enum StatePosition: string
{
    case Start = 'start';
    case Middle = 'middle';
    case FinalSuccess = 'final-success';
    case FinalFailed = 'final-failed';
    case FinalClosed = 'final-closed';

    public static function finalFailed()
    {
        return [self::FinalClosed, self::FinalFailed];
    }

    public function isStart()
    {
        return $this == self::Start;
    }

    public function isFinal()
    {
        return str_contains($this->value, 'final');
    }

    public function isFinalFailed()
    {
        return in_array($this, self::finalFailed());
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

    public function getClass()
    {
        return match ($this) {
            self::Start => 'start',
            self::Middle => 'middle',
            self::FinalSuccess => 'final-success',
            self::FinalFailed => 'final-failed',
            self::FinalClosed => 'final-closed',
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
