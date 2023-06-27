<?php

namespace App\Modules\SalesFlow\Payment\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class PaymentException extends BusinessException
{
    const PAYMENT_CANNOT_BE_PAID = 'سبد شما قابل پرداخت نمی باشد.';

    public static function paymentCannotBePaid()
    {
        throw new self(self::PAYMENT_CANNOT_BE_PAID);
    }
}
