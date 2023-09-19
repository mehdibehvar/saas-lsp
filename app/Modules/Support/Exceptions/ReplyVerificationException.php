<?php

namespace App\Modules\Support\Exceptions;

use App\Core\General\Contracts\Exceptions\BusinessException;

class ReplyVerificationException extends BusinessException
{
    private const ALREADY_VERIFIED = 'شما قبلا پاسخ دیگری را انتخاب کرده اید.';

    public static function alreadyVerified(): self
    {
        return new static(self::ALREADY_VERIFIED);
    }
}
