<?php

namespace App\Services\HashId;

use App\Services\HashId\Contracts\HashIdService;
use Illuminate\Support\ServiceProvider;

class HashIdServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(HashIdService::class, function ($app) {
            $salt = config('hashid.global.salt');
            $length = config('hashid.global.length');
            return new HashIdAdapter($salt, $length);
        });
    }
}
