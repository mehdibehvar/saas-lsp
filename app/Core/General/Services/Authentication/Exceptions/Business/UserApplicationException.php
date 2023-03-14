<?php

namespace App\Core\General\Services\Authentication\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class UserApplicationException extends BusinessException
{
    public const MOBILE_OR_PASSWORD_IS_INCORRECT = 'رمز عبور یا شماره موبایل اشتباه است';
    public const EMAIL_OR_PASSWORD_IS_INCORRECT = 'رمز عبور یا ایمیل اشتباه است';
    public const EMAIL_IS_NOT_VERIFIED = 'ایمیل احراز هویت نشده است';
    public const EMAIL_IS_ALREADY_VERIFIED = 'ایمیل احراز هویت شده است';
    public const EMAIL_OR_MOBILE_IS_ALREADY_VERIFIED = 'ایمیل یا شماره موبایل احراز هویت شده است';
    public const MOBILE_OR_EMAIL_ALREADY_EXISTS = 'موبایل یا ایمیل از قبل ثبت شده اند';
    public const MOBILE_IS_NOT_VERIFIED = 'موبایل احراز هویت نشده است';
    public const USER_EXISTS = 'کاربر وجود دارد';
    public const USER_DOES_NOT_EXIST = 'کاربری با این مشخصات وجود ندارد.';
    public const OTP_HAS_EXPIRED = 'کد احراز هویت منقضی شده است';
    public const OTP_IS_INCORRECT = 'کد احراز هویت نادرست است';
    public const OTP_HAS_SENT = 'کد احراز هویت ارسال شده است';

    public static function mobileOrPasswordIsIncorrect(): self
    {
        return new self(self::MOBILE_OR_PASSWORD_IS_INCORRECT);
    }

    public static function emailOrPasswordIsIncorrect(): self
    {
        return new self(self::EMAIL_OR_PASSWORD_IS_INCORRECT);
    }

    public static function emailIsNotVerified(): self
    {
        return new self(self::EMAIL_IS_NOT_VERIFIED);
    }

    public static function emailIsAlreadyVerified(): self
    {
        return new self(self::EMAIL_IS_ALREADY_VERIFIED);
    }

    public static function emailOrMobileIsAlreadyVerified(): self
    {
        return new self(self::EMAIL_OR_MOBILE_IS_ALREADY_VERIFIED);
    }


    public static function mobileOrEmailAlreadyExists(): self
    {
        return new self(self::MOBILE_OR_EMAIL_ALREADY_EXISTS);
    }

    public static function mobileIsNotVerified(): self
    {
        return new self(self::MOBILE_IS_NOT_VERIFIED);
    }

    public static function userDoesNotExist(): self
    {
        return new self(self::USER_DOES_NOT_EXIST);
    }

    public static function userExists(): self
    {
        return new self(self::USER_EXISTS);
    }

    public static function otpHasExpired(): self
    {
        return new self(self::OTP_HAS_EXPIRED);
    }

    public static function otpIsIncorrect(): self
    {
        return new self(self::OTP_IS_INCORRECT);
    }

    public static function otpHasSent(): self
    {
        return new self(self::OTP_HAS_SENT);
    }
}
