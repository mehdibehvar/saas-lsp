<?php

namespace Core\User\AuthService\Utilities;

class OtpGenerator
{
    public static function generateNumber(): int
    {
        return random_int(100000, 999999);
    }
}
