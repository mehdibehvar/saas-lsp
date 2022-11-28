<?php

namespace App\Providers;

use App\Services\Access\AccessService;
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

        $this->app->bind('accessService', function (){
            return new AccessService();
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
