<?php

namespace Modules\Support\Exceptions;

use Core\Contracts\BusinessException;

class ReplyException extends BusinessException
{
    private const CANNOT_BE_ANSWERED = 'به این تاپیک نمیتوان پاسخی داد';

    public static function cannotBeAnswered(): ReplyException
    {
        return new static(self::CANNOT_BE_ANSWERED);
    }
}
