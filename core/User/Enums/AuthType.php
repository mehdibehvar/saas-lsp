<?php

namespace Core\User\Enums;

use Core\User\AuthService\Strategies\OtpBased;
use Core\User\AuthService\Strategies\PasswordBased;
use Core\User\AuthService\Strategies\SocialBased;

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
