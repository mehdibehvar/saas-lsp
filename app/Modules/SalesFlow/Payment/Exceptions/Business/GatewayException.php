<?php

namespace App\Modules\SalesFlow\Payment\Exceptions\Technical;

use App\Core\General\Contracts\Exceptions\TechnicalException;

class GatewayException extends TechnicalException
{
    const GATEWAY_NOT_FOUND = 'درگاهی یافت نشد.';

    public static function GatewayNotFound()
    {
        return new self(self::GATEWAY_NOT_FOUND);
    }
}
