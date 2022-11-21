<?php

namespace Core\User\Exceptions\Business;

use Core\Contracts\BusinessException;

class UserApplicationException extends BusinessException
{
    public const USER_DOES_NOT_EXIST = 'کاربری وجود ندارد.';
    public const MOBILE_OR_PASSWORD_IS_INCORRECT = 'رمز عبور یا شماره موبایل اشتباه است';
    public const USER_EXISTS = 'کاربر وجود دارد';
    public const OTP_HAS_EXPIRED = 'کد احراز هویت منقضی شده است';
    public const OTP_IS_INCORRECT = 'کد احراز هویت نادرست است';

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

    public static function otpHasExpired(): self
    {
        return new self(self::OTP_HAS_EXPIRED);
    }

    public static function otpIsIncorrect(): self
    {
        return new self(self::OTP_IS_INCORRECT);
    }
}
