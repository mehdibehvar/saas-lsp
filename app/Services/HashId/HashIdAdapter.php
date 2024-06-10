<?php

namespace App\Services\HashId;

use App\Services\HashId\Contracts\HashIdService;
use Hashids\Hashids;

class HashIdAdapter implements HashIdService
{
    protected Hashids $hashIdService;

    public function __construct($salt, $length)
    {
        $this->hashIdService = new Hashids($salt, $length);
    }

    public function encode(int|string ...$value): string
    {
        return config('hashid.global.prefix') . $this->hashIdService->encode(...$value);
    }

    public function decode(string $hash): array
    {
        return $this->hashIdService->decode($hash);
    }

    public function singleDecode(int|string $hash): int|string
    {
        return $this->hashIdService->decode($hash)[0] ?? '';
    }

}
