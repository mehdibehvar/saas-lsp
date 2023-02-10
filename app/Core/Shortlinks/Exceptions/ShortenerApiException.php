<?php

namespace App\Core\Shortlinks\Exceptions;

use App\Core\General\Contracts\Exceptions\TechnicalException;

class ShortenerApiException extends TechnicalException
{
    public const API_CONNECTION_FAILED = 'مشکلی رخ داده است، دوباره تلاش کنید.';
    public const URL_NOT_EXISTS = 'آدرس لینک وارد نشده است.';

    public static function apiConnectionFailed()
    {
        return new self(self::API_CONNECTION_FAILED);
    }

    public static function urlNotExsits()
    {
        return new self(self::URL_NOT_EXISTS);
    }
}
