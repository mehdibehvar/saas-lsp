<?php

namespace App\Modules\SalesFlow\Payment\Exceptions\Technical;

use App\Core\General\Contracts\Exceptions\TechnicalException;

class GatewayException extends TechnicalException
{
    const COMMUNICATION_FAILED = 'مشکل رخ داده است، لطفا مجددا تلاش کنید.';

    public static function communicationFailed()
    {
        return new self(self::COMMUNICATION_FAILED);
    }
}
