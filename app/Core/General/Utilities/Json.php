<?php

namespace App\Core\General\Utilities;

class Json
{
    public static function toArray(string $data): array
    {
        return json_decode($data, true) ?? [];
    }
}
