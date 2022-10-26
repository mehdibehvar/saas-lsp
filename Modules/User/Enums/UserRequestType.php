<?php

namespace Modules\User\Enums;

enum UserRequestType: int
{
    case COURSE_REQUEST = 1;
    case PAYMENT_PLAN_REQUEST = 2;

    public function toPersian(): string
    {
        return match ($this) {
            UserRequestType::COURSE_REQUEST => 'درخواست برگزاری دوره جدید',
            UserRequestType::PAYMENT_PLAN_REQUEST => 'درخواست پلن پرداختی خاص',
        };
    }
}
