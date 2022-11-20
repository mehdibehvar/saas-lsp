<?php

namespace Core\User\AuthService;

enum AuthType: string
{
    case OtpBased = 'OtpBased';
    case PasswordBased = 'PasswordBased';

    public function toClass()
    {
        return match ($this) {
            self::OtpBased => OtpBased::class,
            self::PasswordBased => PasswordBased::class,
        };
    }
}
