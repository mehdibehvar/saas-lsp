<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Payment\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class PaymentException extends BusinessException
{
    public const PAYMENT_HAS_ALREADY_PAID = 'پرداخت شما قبلا انجام شده است';

    public static function paymentHasAlreadyPaid(): self
    {
        return new self(self::PAYMENT_HAS_ALREADY_PAID);
    }
}
