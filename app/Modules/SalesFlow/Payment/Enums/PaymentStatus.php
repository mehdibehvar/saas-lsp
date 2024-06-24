<?php

namespace App\Modules\SalesFlow\Payment\Enums;

enum PaymentStatus: int
{
    case UNPAID = 0;
    case PAID = 1;
    case CANCELED = 2;

    public function isPaid()
    {
        return $this == self::PAID;
    }

    public function isUnpaid()
    {
        return $this == self::UNPAID;
    }

    public function isCanceled()
    {
        return $this == self::CANCELED;
    }

    public function toPersian()
    {
        return match ($this) {
            self::UNPAID => 'پرداخت نشده',
            self::PAID => 'پرداخت شده',
            self::CANCELED => 'لغو شده',
        };
    }

    public function toClass()
    {
        return match ($this) {
            self::UNPAID => 'text-warning',
            self::PAID => 'text-success',
            self::CANCELED => 'text-danger',
        };
    }
}
