<?php

namespace App\Services\Authentication\Enums;

use App\Services\Authentication\Strategies\OtpBased;
use App\Services\Authentication\Strategies\PasswordBased;
use App\Services\Authentication\Strategies\SocialBased;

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
