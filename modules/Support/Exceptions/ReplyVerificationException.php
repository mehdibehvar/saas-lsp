<?php

namespace Modules\Support\Exceptions;

use Core\Contracts\BusinessException;

class ReplyVerificationException extends BusinessException
{
    private const ALREADY_VERIFIED = 'این تایپ قبلا پاسخ تایید شده داشته';

    public static function alreadyVerified(): ReplyVerificationException
    {
        return new static(self::ALREADY_VERIFIED);
    }
}
