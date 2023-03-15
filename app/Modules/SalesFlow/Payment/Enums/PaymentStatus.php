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
}
