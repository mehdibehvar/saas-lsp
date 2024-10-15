<?php

namespace App\Core\User\Utilities;

class HashUtilities
{
    public static function isBcryptHash(string $hash): bool
    {
        return strlen($hash) === 60 && str_starts_with($hash, '$2y$');
    }
}
