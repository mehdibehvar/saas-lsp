<?php

namespace App\Core\Authentication\Enums;

use App\Core\Authentication\AuthService\Providers\OtpProvider;
use App\Core\Authentication\AuthService\Providers\PasswordProvider;
use App\Core\Authentication\AuthService\Providers\SocialProvider;

enum AuthProviders: string
{
    case OtpProvider = 'otp';
    case PasswordProvider = 'password';
    case SocialProvider = 'social';

    public function getProvider()
    {
        return match ($this) {
            self::OtpProvider => app(OtpProvider::class),
            self::PasswordProvider => app(PasswordProvider::class),
            self::SocialProvider => app(SocialProvider::class),
        };
    }
}
