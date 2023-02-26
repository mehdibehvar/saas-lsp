<?php

namespace App\Modules\Support\Exceptions;

use App\Core\General\Contracts\Exceptions\BusinessException;

class RateException extends BusinessException
{
    public const INVALID_RATE_VALUE = 'مقدار وارد شده معتبر نمی باشد.';

    public static function invalidRateValue()
    {
        return new self(self::INVALID_RATE_VALUE);
    }
}
