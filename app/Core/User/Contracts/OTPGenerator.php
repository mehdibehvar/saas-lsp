<?php

namespace App\Core\User\Contracts;

interface OTPGenerator
{
    public function generate(): string;
}
