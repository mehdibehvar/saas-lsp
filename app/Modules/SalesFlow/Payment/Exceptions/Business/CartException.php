<?php

namespace App\Modules\SalesFlow\Payment\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class CartException extends BusinessException
{
    const CART_CANNOT_BE_PAID = 'سبد شما قابل پرداخت نمی باشد.';

    public static function cartCannotBePaid()
    {
        throw new self(self::CART_CANNOT_BE_PAID);
    }
}
