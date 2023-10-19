<?php

namespace App\Modules\SalesFlow\Cart\Enums;

enum CouponType : string
{
    case AMOUNT = 'amount';
    case PERCENT = 'percent';

    public function isAmount(): bool
    {
        return $this == self::AMOUNT;
    }

    public function isPercent(): bool
    {
        return $this == self::PERCENT;
    }

    public function isDefault(): bool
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
