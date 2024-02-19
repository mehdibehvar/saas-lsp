<?php

namespace App\Core\Notify\Services\MassNotification\Exceptions;

use Exception;

class MassException extends Exception
{
    private const NO_RECIPIENT_FOUND = 'متاسفانه کاربری برای دریافت اطلاعیه یافت نشد!';

    public static function noRecipientFound()
    {
        return new self(self::NO_RECIPIENT_FOUND);
    }
}
