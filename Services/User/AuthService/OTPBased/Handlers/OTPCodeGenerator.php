<?php

namespace Services\User\AuthService\OTPBased\Handlers;

use Illuminate\Support\Str;

class OTPCodeGenerator
{
    public function generate(): int
    {
        return random_int(100000, 999999);
    }
}
