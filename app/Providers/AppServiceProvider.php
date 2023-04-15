<?php

namespace App\Providers;

use App\Core\General\Services\Authentication\CustomRequestValidation;
use App\Core\Platform\Entities\Platform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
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
        $this->addCurrentUserToRequestInstance();
        $this->loadCurrentUserVariableInViews();
        $this->cachePlatformModules();
        $this->forceHttps();
        $this->registerCustomValidations();
    }

    private function addCurrentUserToRequestInstance(): void
    {
        $this->app->bind('Illuminate\Http\Request', function () {
            $request = Request::capture();

            $currentUser = Cache::get('current_user');

            if ($currentUser) {
                $request->current_user = $currentUser;
            } else {
                $request->current_user = current_user();
            }

            return $request;
        });
    }

    private function loadCurrentUserVariableInViews(): void
    {
        view()->composer('*', function ($view) {
            $view->with('current_user', current_user());
        });
    }

    private function forceHttps(): void
    {
        if ($this->app->environment('production')) {
            \URL::forceScheme('https');
        }
    }

    private function registerCustomValidations(): void
    {
        (new CustomRequestValidation())->extendValidation();
    }

    private function cachePlatformModules(): void
    {
        if (!Schema::hasTable('core_platform')) {
            return;
        }
        if (!Cache::get('platform_modules')) {
            if (Platform::all()->count() > 1) {
                Cache::forever('platform_modules', Platform::all());
            }
        }

        if (Cache::get('platform_modules')) {
            $modules = Cache::get('platform_modules');
            if ($modules->count() != Platform::all()->count()) {
                Cache::delete('platform_modules');
                Cache::forever('platform_modules', Platform::all());
            }
        }
    }
}
