<?php

namespace App\Services\Crypto;

use App\Services\Crypto\Contracts\CryptoService;
use Illuminate\Support\ServiceProvider;

class CryptoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CryptoService::class, CryptoManager::class);
    }
}
