<?php

namespace App\Providers;

use App\Core\General\Services\Authentication\CustomRequestValidation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        view()->composer('*', function ($view) {
            $view->with('user', Auth::user());
        });

        if ($this->app->environment('production')) {
            \URL::forceScheme('https');
        }

        (new CustomRequestValidation())->extendValidation();
    }
}
