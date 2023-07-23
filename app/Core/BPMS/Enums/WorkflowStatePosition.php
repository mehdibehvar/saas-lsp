<?php

namespace App\Core\BPMS\Enums;

enum WorkflowStatePosition: string
{
    case Start = 'start';
    case Middle = 'middle';
    case FinalSuccess = 'final-success';
    case FinalFailed = 'final-failed';

    public function toPersian()
    {
        return match ($this) {
            self::Start => 'آغازین',
            self::Middle => 'میانی',
            self::FinalSuccess => 'پایانی موفق',
            self::FinalFailed => 'پایانی ناموفق',
        };
    }

    public function toClass()
    {
        return match ($this) {
            self::Start => 'text-secondary',
            self::Middle => 'text-primary',
            self::FinalSuccess => 'text-success',
            self::FinalFailed => 'text-danger',
        };
    }
}
