<?php

namespace App\Core\BPMS\Enums;

enum StatePosition: string
{
    case Start = 'start';
    case Middle = 'middle';
    case FinalSuccess = 'final-success';
    case FinalFailed = 'final-failed';
    case FinalClosed = 'final-closed';

    public static function finals(): array
    {
        return [self::FinalSuccess, self::FinalClosed, self::FinalFailed];
    }

    public static function finalFailed(): array
    {
        return [self::FinalClosed, self::FinalFailed];
    }

    public function isStart(): bool
    {
        return $this == self::Start;
    }

    public function isFinalSuccess(): bool
    {
        return $this == self::FinalSuccess;
    }

    public function isFinal(): bool
    {
        return str_contains($this->value, 'final');
    }

    public function isFinalFailed(): bool
    {
        return in_array($this, self::finalFailed());
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::Start => 'آغازین',
            self::Middle => 'میانی',
            self::FinalSuccess => 'پایانی موفق',
            self::FinalFailed => 'پایانی ناموفق',
            self::FinalClosed => 'بسته شده',
        };
    }

    public function colorClass(): string
    {
        return match ($this) {
            self::Start => 'secondary',
            self::Middle => 'primary',
            self::FinalSuccess => 'success',
            self::FinalFailed => 'danger',
            self::FinalClosed => 'secondary-50',
        };
    }

    public function getUIClass(): string
    {
        return match ($this) {
            self::Start => 'start',
            self::Middle => 'middle',
            self::FinalSuccess => 'success',
            self::FinalFailed => 'failed',
            self::FinalClosed => 'closed',
        };
    }

    public function textColor(): string
    {
        return "text-{$this->colorClass()}";
    }

    public function bgColor(): string
    {
        return "bg-{$this->colorClass()}";
    }

    public function getJSActionClass(): string
    {
        return match ($this) {
            self::FinalClosed, self::Start, self::Middle => '',
            self::FinalSuccess => 'hidden-followup-date',
            self::FinalFailed => 'replace-followup-date',
        };
    }
}
