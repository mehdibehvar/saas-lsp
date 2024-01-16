<?php

namespace App\Core\General\Utilities;

use Illuminate\Support\Facades\Http;

class RemoteFile
{
    public static function exists(string $fullFilePath): bool
    {
        $response = Http::head($fullFilePath);
        return $response->successful();
    }
}
