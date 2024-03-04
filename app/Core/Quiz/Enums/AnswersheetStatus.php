<?php

namespace App\Core\Quiz\Enums;

enum AnswersheetStatus: string
{
    case Inprogress = 'inprogress';
    case AwaitingCorrection = 'awaiting_correction';
    case Failed = 'failed';
    case Passed = 'passed';
    case Canceled = 'canceled';
    case Survey = 'survey';

    public function toPersian(): string
    {
        return match ($this) {
            self::Inprogress => 'در حال پاسخگویی',
            self::AwaitingCorrection => 'در انتظار تصحیح',
            self::Failed => 'رد شده',
            self::Passed => 'قبول شده',
            self::Canceled => 'کنسل شده',
            self::Survey => 'نظر سنجی',
        };
    }

    public function toClass(): string
    {
        return match ($this) {
            self::Inprogress => 'text-secondary',
            self::AwaitingCorrection => 'text-warning',
            self::Failed => 'text-danger',
            self::Passed => 'text-success-70',
            self::Canceled => 'text-secondary',
            self::Survey => 'text-secondary',
        };
    }
}
