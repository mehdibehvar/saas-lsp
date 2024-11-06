<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class DBStatus
{
    public static function isDatabaseReady(string|null $connection = null): bool
    {
        $isReady = true;
        try {
            DB::connection($connection)->getPdo();
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), compact('exception'));
            $isReady = false;
        }

        return $isReady;
    }

    public static function isRedisReady(string|null $connection = null): bool
    {
        $isReady = true;
        try {
            $redis = Redis::connection($connection);
            $redis->connect();
            $redis->disconnect();
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), compact('exception'));
            $isReady = false;
        }

        return $isReady;
    }
}
