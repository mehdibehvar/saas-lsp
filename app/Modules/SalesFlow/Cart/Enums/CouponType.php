<?php

namespace App\Modules\SalesFlow\Cart\Enums;

enum CouponType : string
{
    case AMOUNT = 'amount';
    case PERCENT = 'percent';

    public function toPersian(): string
    {
        return match ($this) {
            self::AMOUNT => 'مبلغ',
            self::PERCENT => 'درصد',
        };
    }
}
