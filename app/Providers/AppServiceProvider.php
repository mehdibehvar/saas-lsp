<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Core\General\Services\Authentication\CustomRequestValidation;
use App\Core\Platform\Entities\Platform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
//        $this->addCurrentUserToRequestInstance();
        $this->loadCurrentUserVariableInViews();
        $this->cachePlatformModules();
        $this->forceHttps();
        $this->registerCustomValidations();
        if($this->app->environment('testing'))
        {
            DB::listen(function($query){
                Log::info('DB QUERY: '.$query->sql,[
                    'bindings' => $query->bindings,
                    'time' => $query->time
                ]);
            });
        }
    }

    private function addCurrentUserToRequestInstance(): void
    {
        $this->app->bind('Illuminate\Http\Request', function () {
            $request = Request::capture();
            $request->current_user = current_user();
            return $request;
        });
    }

    private function loadCurrentUserVariableInViews(): void
    {
        view()->composer('*', function ($view) {
            $view->with('current_user', Auth::user());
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
