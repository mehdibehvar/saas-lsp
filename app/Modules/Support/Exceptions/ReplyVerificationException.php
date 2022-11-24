<?php

namespace Modules\Support\Exceptions;

// TODO: Find class App\Core\Exception\BusinessRuleException; => replace Exception
use Exception;

class ReplyVerificationException extends Exception
{
    private const ALREADY_VERIFIED = 'این تایپ قبلا پاسخ تایید شده داشته';

    public static function alreadyVerified(): ReplyVerificationException
    {
        return new static(self::ALREADY_VERIFIED);
    }
}
