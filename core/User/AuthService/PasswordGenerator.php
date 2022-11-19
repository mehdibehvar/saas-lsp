<?php

namespace Services\User\AuthService;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PasswordGenerator
{
    public static function generatePassword(int $length = 8): string
    {
        return Hash::make(Str::random($length));
    }

    public static function generateStrongPassword(): string
    {
        return '';
    }
}
