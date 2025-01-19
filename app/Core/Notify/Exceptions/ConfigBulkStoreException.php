<?php

namespace App\Core\Notify\Exceptions;

use App\Exceptions\TechnicalException;

class ConfigBulkStoreException extends TechnicalException
{
    private const ERROR_MESSAGE = 'در هنگام ذخیره سازی اطلاعات مشکلی رخ داد، لطفا مجددا تلاش کنید.';

    public static function processFailed(): self
    {
        return new self(self::ERROR_MESSAGE);
    }
}
