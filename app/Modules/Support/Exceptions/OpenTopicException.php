<?php

namespace Modules\Support\Exceptions;

use Core\Contracts\Exceptions\BusinessException;

class OpenTopicException extends BusinessException
{
    public const UNAUTHORIZED = 'رای ثبت سوال در یک دوره باید اشتراک آن را داشته باشید';

    public static function unauthorized(): self
    {
        return new static(self::UNAUTHORIZED);
    }
}
