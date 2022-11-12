<?php

namespace Modeles\Support\Exceptions;

// TODO: Find class App\Core\Exception\BusinessRuleException; => replace Exception
use Exception;

class ReplyException extends Exception
{
    private const CANNOT_BE_ANSWERED = 'به این تاپیک نمیتوان پاسخی داد';

    public static function cannotBeAnswered(): ReplyException
    {
        return new static(self::CANNOT_BE_ANSWERED);
    }
}
