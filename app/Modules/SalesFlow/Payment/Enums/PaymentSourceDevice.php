<?php

namespace App\Modules\SalesFlow\Payment\Enums;

enum PaymentSourceDevice: int
{
    case WEB = 0;
    case APP = 1;

    public function toPersian(): string
    {
        return match ($this) {
            self::WEB => 'وب سایت',
            self::APP => 'اپلیکیشن',
        };
    }
}
