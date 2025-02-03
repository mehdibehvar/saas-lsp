<?php

namespace App\Utilities;

use Hashids\Hashids;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ModelHashId
{
    private const MIN_HASH_LENGTH = 4;

    public static function encode(int|string $key): string
    {
        return 'h' . self::getHashidsService()->encode($key);
    }

    public static function decode(null|string $value): int|string|null
    {
        if ($value === null) {
            return null;
        }

        if (is_numeric($value)) {
            return $value;
        }

        if (! Str::startsWith($value, 'h')) {
            return $value;
        }

        try {
            $value = ltrim($value, 'h');
            $decoded = self::getHashidsService()->decode($value);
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

    private static function getHashidsService(): Hashids
    {
        return new Hashids(
            config('hashid.global.salt'),
            self::MIN_HASH_LENGTH
        );
    }
}
