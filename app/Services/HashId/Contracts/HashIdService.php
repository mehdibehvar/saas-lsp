<?php

namespace App\Services\HashId\Contracts;

interface HashIdService
{
    public function encode(string ...$value): string;

    public function decode(string $hash): array;

    public function singleDecode(int|string $hash): int|string;
}
