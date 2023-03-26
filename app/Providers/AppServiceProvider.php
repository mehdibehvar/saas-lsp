<?php

namespace App\Providers;

use App\Core\General\Services\Authentication\CustomRequestValidation;
use Illuminate\Http\Request;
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
        $this->app->bind('Illuminate\Http\Request', function () {
            $request = Request::capture();

            $request->current_user = current_user();

            return $request;
        });

        view()->composer('*', function ($view) {
            $view->with('current_user', current_user());
        });

        if ($this->app->environment('production')) {
            \URL::forceScheme('https');
        }

        (new CustomRequestValidation())->extendValidation();
    }
}
