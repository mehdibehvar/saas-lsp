<?php

namespace App\Providers;

use App\Core\Access\AccessService;
use App\Core\General\Services\Notification\NotificationService;
use App\Core\General\Services\Product\ProductService;
use App\Core\General\Services\User\UserService;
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

        $this->app->bind('notificationService', function () {
            return new NotificationService();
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
