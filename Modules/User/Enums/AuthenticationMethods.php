<?php

namespace Modules\User\Enums;

enum AuthenticationMethods: string
{
    case OtpBase = 'otp_base';
    case PasswordBase = 'password_base';

    public function toPersian(): string
    {
        return match ($this) {
            AuthenticationMethods::OtpBase => 'بر پایه ی OTP',
            AuthenticationMethods::PasswordBase => 'بر پایه ی رمز عبور',
        };
    }
}
