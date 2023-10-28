<?php

namespace App\Core\ShortLink\Services\LinkShortener\Exceptions;

use App\Core\General\Contracts\Exceptions\TechnicalException;

class ShortenerExceptions extends TechnicalException
{
    public const CONNECTION_FAILED = 'ارتباط با سرویس کوتاه کننده برقرار نشد!';
    public const NOT_FOUND = 'لینک کوتاه یافت نشد!';

    public static function customErrorMessage(string $message)
    {
        return new self($message);
    }

    public static function connectionFailed()
    {
        return new self(self::CONNECTION_FAILED);
    }

    public static function notFound()
    {
        return new self(self::NOT_FOUND);
    }
}
