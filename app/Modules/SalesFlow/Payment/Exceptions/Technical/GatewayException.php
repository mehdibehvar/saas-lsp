<?php

namespace App\Modules\SalesFlow\Payment\Exceptions\Technical;

use App\Core\General\Contracts\Exceptions\TechnicalException;

class GatewayException extends TechnicalException
{
    const INVALID_ARGUMENT = 'فرمت پاسخ های پرسونا معتبر نمی باشد.';

    public function invalidArgument()
    {
        return new self(self::INVALID_ARGUMENT);
    }
}
