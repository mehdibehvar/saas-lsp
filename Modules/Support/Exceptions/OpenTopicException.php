<?php

namespace Modules\Support\Exceptions;

// TODO: Find class App\Core\Exception\BusinessRuleException; => replace Exception
use Exception;

class OpenTopicException extends Exception
{
    public const UNAUTHORIZED = 'رای ثبت سوال در یک دوره باید اشتراک آن را داشته باشید';

    public static function unauthorized(): OpenTopicException
    {
        return new static(self::UNAUTHORIZED);
    }
}
