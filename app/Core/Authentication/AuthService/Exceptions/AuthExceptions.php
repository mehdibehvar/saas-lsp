<?php

namespace App\Core\Authentication\AuthService\Exceptions;

use App\Core\General\Contracts\Exceptions\TechnicalException;

class AuthExceptions extends TechnicalException
{
    public const MOBILE_OR_PASSWORD_IS_INCORRECT = 'رمز عبور یا شماره موبایل اشتباه است';
    public const USER_DOES_NOT_EXIST = 'کاربری با این مشخصات وجود ندارد.';
    public const OTP_IS_INCORRECT = 'کد احراز هویت نادرست است.';
    public const OTP_HAS_EXPIRED = 'کد احراز هویت منقضی شده است.';
    public const REGISTERED_FAILED = 'ثبت نام انجام نشد.';

    public static function mobileOrPasswordIsIncorrect(): self
    {
        return new self(self::MOBILE_OR_PASSWORD_IS_INCORRECT);
    }

    public static function userDoesNotExist(): self
    {
        return new self(self::USER_DOES_NOT_EXIST);
    }

    public static function otpHasExpired(): self
    {
        return new self(self::OTP_HAS_EXPIRED);
    }

    public static function otpIsIncorrect(): self
    {
        return new self(self::OTP_IS_INCORRECT);
    }

    public static function registeredFailed(): self
    {
        return new self(self::REGISTERED_FAILED);
    }
}
