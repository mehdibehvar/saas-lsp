<?php

namespace App\Modules\SalesFlow\Payment\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class CartException extends BusinessException
{
    const CART_CANNOT_BE_PAID = 'سبد شما قابل پرداخت نمی باشد.';
    const CART_CANNOT_BE_FAILED = 'سبد شما لاک شده است.';

    public static function cartCannotBePaid()
    {
        throw new self(self::CART_CANNOT_BE_PAID);
    }

    public static function cartCannotBeFailed()
    {
        throw new self(self::CART_CANNOT_BE_FAILED);
    }
}
