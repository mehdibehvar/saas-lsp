<?php

namespace App\Modules\SalesFlow\Payment\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class CartException extends BusinessException
{
    const CART_CANNOT_BE_PAID = 'سبد شما قابل پرداخت نمی باشد.';
    const CART_CANNOT_BE_FAILED = 'سبد شما لاک شده است.';
    const CART_NOT_PAID = 'سبد خرید پرداخت شده نمی باشد.';

    /**
     * @throws CartException
     */
    public static function cartCannotBePaid()
    {
        throw new self(self::CART_CANNOT_BE_PAID);
    }

    /**
     * @throws CartException
     */
    public static function cartCannotBeFailed()
    {
        throw new self(self::CART_CANNOT_BE_FAILED);
    }

    /**
     * @throws CartException
     */
    public static function cartNotPaid()
    {
        throw new self(self::CART_NOT_PAID);
    }
}
