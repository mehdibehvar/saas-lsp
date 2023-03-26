<?php

namespace App\Modules\SalesFlow\Payment\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class PaymentException extends BusinessException
{
    const NOT_POSSIBLE_PAY_THIS_CART = 'سبد مورد نظر شما قبلا پرداخت شده است.';

    /**
     * @throws \App\Modules\SalesFlow\Payment\Exceptions\Business\PaymentException
     */
    public static function notPossiblePayThisCart()
    {
        throw new self(self::NOT_POSSIBLE_PAY_THIS_CART);
    }
}
