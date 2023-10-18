<?php

namespace App\Modules\SalesFlow\Cart\Enums;

enum CouponType : string
{
    case AMOUNT = 'amount';
    case PERCENT = 'percent';

    public function isAmount()
    {
        return $this == self::AMOUNT;
    }

    public function isPercent()
    {
        return $this == self::PERCENT;
    }

    public function isDefault()
    {
        return $this == self::PERCENT;
    }

    public function toPersian(): string
    {
        return match ($this) {
            self::AMOUNT => 'مبلغ',
            self::PERCENT => 'درصد',
        };
    }

    public function toIcon(): string
    {
        return match ($this) {
            self::AMOUNT => 'si-cash-r',
            self::PERCENT => 'si-procent-circle-r',
        };
    }
}
