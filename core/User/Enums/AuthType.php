<?php

namespace Core\User\Enums;

use Core\User\AuthService\OtpBased;
use Core\User\AuthService\PasswordBased;
use Core\User\AuthService\SocialBased;

enum AuthType: string
{
    case OtpBased = 'OtpBased';
    case PasswordBased = 'PasswordBased';
    case SocialBased = 'SocialBased';

    public function toClass()
    {
        return match ($this) {
            self::OtpBased => OtpBased::class,
            self::PasswordBased => PasswordBased::class,
            self::SocialBased => SocialBased::class,
        };
    }
}
