<?php

namespace App\Core\Notification\Exceptions;

use App\Core\General\Contracts\Exceptions\TechnicalException;

class SmsChannelExceptions extends TechnicalException
{
    const SERVICE_NOT_WORKING = 'Sms service Not work.';

    public static function serviceNotWork()
    {
        throw new self(self::SERVICE_NOT_WORKING);
    }
}
