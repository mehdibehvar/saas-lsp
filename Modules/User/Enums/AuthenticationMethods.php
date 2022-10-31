<?php

namespace Modules\User\Enums;

enum AuthenticationMethods: string
{
    case OtpBase = 'OTPBased';
    case PasswordBase = 'PasswordBased';

    public function toPersian(): string
    {
        return match ($this) {
            AuthenticationMethods::OtpBase => 'بر پایه ی OTP',
            AuthenticationMethods::PasswordBase => 'بر پایه ی رمز عبور',
        };
    }
}
