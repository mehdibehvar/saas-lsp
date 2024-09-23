<?php

namespace App\Services\SafeExecution;

use Illuminate\Support\Facades\Cache;

class LockManager
{
    public function acquireLock(string $key, int $ttl): bool
    {
        return Cache::add($key, 'locked', $ttl);
    }

    public function releaseLock(string $key): void
    {
        Cache::forget($key);
    }
}
