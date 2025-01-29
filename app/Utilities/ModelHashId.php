<?php

namespace App\Utilities;

use Hashids\Hashids;
use Illuminate\Support\Facades\Log;

class ModelHashId
{
    public static function encode(int|string $key): string
    {
        $service = new Hashids(config('hashid.global.salt'), 5);

        return $service->encode($key);
    }

    public static function decode(null|string $value): int|string|null
    {
        if ($value === null) {
            return null;
        }

        try {
            $service = new Hashids(config('hashid.global.salt'), 5);
            $decoded = $service->decode($value);
            if (! empty($decoded)) {
                $value = $decoded[0];
            }
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), compact('exception'));
        }

        return $value;
    }

    public static function isHashed(int|string $key): bool
    {
        try {
            $unHashed = self::decode($key);
            if ($key !== $unHashed) {
                return true;
            }
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), compact('exception'));
        }

        return false;
    }
}
