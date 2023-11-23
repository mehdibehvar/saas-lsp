<?php

namespace App\Modules\SalesFlow\Cart\Services\CouponApplier;

use App\Core\General\Contracts\Exceptions\BusinessException;

class CouponApplierException extends BusinessException
{
    public const COUPON_DOES_NOT_EXIST = 'کدتخفیف یافت نشد!';

    public static function customMessage(string $message): self
    {
        return new self($message);
    }

    public static function couponDoesNotExist(): self
    {
        return new self(self::COUPON_DOES_NOT_EXIST);
    }
}
