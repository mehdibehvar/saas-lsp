<?php

namespace App\Services\Crypto;

use App\Services\Crypto\Contracts\CryptoService;
use App\Services\Crypto\Enums\EncryptMethodEnum;

class CryptoManager implements CryptoService
{
    private string $cryptoKey;
    private string $cryptoIv;

    public function __construct(
        ?string $cryptoKey = null,
        ?string $cryptoIV = null
    )
    {
        $this->cryptoKey = $cryptoKey ?? config('crypto.global.key');
        $this->cryptoIv = $cryptoIV ?? config('crypto.global.iv');
    }

    public function encrypt(string $value, ?EncryptMethodEnum $encryptMethod = null): string
    {
        $encryptMethod = $encryptMethod ?? EncryptMethodEnum::AES_256_CBC;

        list($key, $iv) = match($encryptMethod) {
            default => $this->getAESMethodKeyIv(),
        };

        return base64_encode(openssl_encrypt($value, $encryptMethod->value, $key, 0, $iv));
    }

    public function decrypt(string $hash, ?EncryptMethodEnum $encryptMethod = null): string
    {
        $encryptMethod = $encryptMethod ?? EncryptMethodEnum::AES_256_CBC;

        list($key, $iv) = match($encryptMethod) {
            default => $this->getAESMethodKeyIv(),
        };

        return openssl_decrypt(base64_decode($hash), $encryptMethod->value, $key, 0, $iv);
    }

    private function getAESMethodKeyIv(): array
    {
        $key = hash('sha256', $this->cryptoKey);
        $iv = substr(hash('sha256', $this->cryptoIv), 0, 16);

        return [$key, $iv];
    }
}
