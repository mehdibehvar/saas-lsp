<?php

namespace App\Modules\Support\Exceptions;

use App\Core\General\Contracts\Exceptions\BusinessException;

class ReplyException extends BusinessException
{
    private const CANNOT_BE_ANSWERED = 'به این تاپیک نمیتوان پاسخی داد.';
    private const RATER_DOES_NOT_ACCESS = 'به این پاسخ نمی توان امتیاز داد.';

    public static function cannotBeAnswered(): self
    {
        return new static(self::CANNOT_BE_ANSWERED);
    }

    public static function connotBeReate(): self
    {
        return new static(self::RATER_DOES_NOT_ACCESS);
    }
}
