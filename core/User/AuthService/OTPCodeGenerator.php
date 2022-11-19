<?php

namespace Services\User\AuthService;

class OTPCodeGenerator
{
    public function generate(): int
    {
        return random_int(100000, 999999);
    }
}
