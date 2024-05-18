<?php

namespace App\Services\Crypto\Contracts;

interface CryptoService
{
    public function encrypt(string $value): string;

    public function decrypt(string $hash): string;
}
