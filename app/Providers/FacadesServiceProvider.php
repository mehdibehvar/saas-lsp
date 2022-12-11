<?php

namespace App\Providers;

use App\Services\Access\AccessService;
use App\Services\Product\ProductService;
use App\Services\User\UserService;
use Illuminate\Support\ServiceProvider;

class FacadesServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('userService', function () {
            return new UserService();
        });

        $this->app->bind('accessService', function () {
            return new AccessService();
        });

        $this->app->bind('productService', function () {
            return new ProductService();
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
