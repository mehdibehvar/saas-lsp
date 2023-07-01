<?php

namespace App\Core\BPMS\Shared\Enums;

use App\Core\BPMS\Shared\Jobs\SendEmail;
use App\Core\BPMS\Shared\Jobs\SendSms;

enum WorkflowStateActionType: int
{
    case SendSms = 1;
    case SendEmail = 2;
    case MoveToTheNextStep = 3;
    case MoveToThePreviousStep = 4;
    case CloseTheTask = 5;

    public function toPersian(): string
    {
        return match ($this) {
            self::SendSms => 'ارسال پیامک',
            self::SendEmail => 'ارسال ایمیل',
            self::MoveToTheNextStep => 'انتقال به مرحله ی بعد',
            self::MoveToThePreviousStep => 'انتقال به مرحله ی قبل',
            self::CloseTheTask => 'بستن تسک',
        };
    }

    public function jobClass()
    {
        return match ($this) {
            self::SendSms => SendSms::class,
            self::SendEmail => SendEmail::class,
        };
    }
}
