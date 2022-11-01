<?php

namespace Modules\User\Enums;

enum AuthenticationMethods: string
{
    case OtpBased = 'OTPBased';
    case PasswordBased = 'PasswordBased';
    case SocialBased = 'SocialBased';

    public function toPersian(): string
    {
        return match ($this) {
            AuthenticationMethods::OtpBased => 'بر پایه ی OTP',
            AuthenticationMethods::PasswordBased => 'بر پایه ی رمز عبور',
            AuthenticationMethods::SocialBased => 'بر پایه اپلیکیشن های بیرونی',
        };
    }
}
