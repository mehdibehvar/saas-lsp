<?php

namespace App\Modules\Support\Exceptions;

use App\Core\General\Contracts\Exceptions\BusinessException;

class TopicException extends BusinessException
{
    public const UNAUTHORIZED = 'رای ثبت سوال در یک دوره باید اشتراک آن را داشته باشید';
    public const INVALID_ARGUMENT = 'فرمت آرای معتبر نمی باشد.';

    public static function invalidArgument()
    {
        return new self(self::INVALID_ARGUMENT);
    }

    public static function unauthorized(): self
    {
        return new static(self::UNAUTHORIZED);
    }
}
