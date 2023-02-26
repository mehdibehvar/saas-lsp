<?php

namespace App\Modules\Support\Exceptions;

use App\Core\General\Contracts\Exceptions\BusinessException;

class ReplyVerificationException extends BusinessException
{
    private const ALREADY_VERIFIED = 'این تایپ قبلا پاسخ تایید شده داشته';

    public static function alreadyVerified(): self
    {
        return new static(self::ALREADY_VERIFIED);
    }
}
