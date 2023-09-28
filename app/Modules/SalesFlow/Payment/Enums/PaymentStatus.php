<?php

namespace App\Modules\SalesFlow\Payment\Enums;

enum PaymentStatus: int
{
    case UNPAID = 0;
    case PAID = 1;

    public function isPaid()
    {
        return $this == self::PAID;
    }

    public function isUnpaid()
    {
        return $this == self::UNPAID;
    }

    public function toPersian()
    {
        return match ($this) {
            self::UNPAID => 'پرداخت نشده',
            self::PAID => 'پرداخت شده',
        };
    }

    public function toClass()
    {
        return match ($this) {
            self::UNPAID => 'text-danger',
            self::PAID => 'text-success',
        };
    }
}
