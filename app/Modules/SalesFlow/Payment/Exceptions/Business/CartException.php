<?php

declare(strict_types=1);

namespace App\Modules\SalesFlow\Payment\Exceptions\Business;

use App\Exceptions\BusinessException;

class CartException extends BusinessException
{
    public const CART_HAS_ALREADY_PAID = 'سبد شما قبلا پرداخت شده است.';

    public static function cartHasAlreadyPaid()
    {
        return new self(self::CART_HAS_ALREADY_PAID);
    }

    public static function Pro()
    {

    }
}
