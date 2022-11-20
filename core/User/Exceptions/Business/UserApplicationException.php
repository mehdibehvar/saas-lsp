<?php

namespace Services\User\Exceptions;

use Services\Contracts\BusinessException;

class UserApplicationException extends BusinessException
{
    public const USER_DOES_NOT_EXIST = 'کاربری وجود ندارد.';
    public const MOBILE_OR_PASSWORD_IS_INCORRECT = 'رمز عبور یا شماره موبایل اشتباه است';
    public const USER_EXISTS = 'کاربر وجود دارد';

    public static function userDoesNotExist(): self
    {
        return new self(self::USER_DOES_NOT_EXIST);
    }

    public static function userExists(): self
    {
        return new self(self::USER_EXISTS);
    }

    public static function mobileOrPasswordIsIncorrect(): self
    {
        return new self(self::MOBILE_OR_PASSWORD_IS_INCORRECT);
    }
}
