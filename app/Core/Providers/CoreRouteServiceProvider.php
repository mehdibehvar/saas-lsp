<?php

namespace Core\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class CoreRouteServiceProvider extends ServiceProvider
{
    public function map()
    {
        $this->mapApiRoutes();

        $this->mapWebRoutes();
    }

    public function mapWebRoutes()
    {
        $root = base_path('app/Core/Routes');
        Route::middleware('web')
            ->group("$root/mentor_routes.php");

        Route::middleware('web')
            ->group("$root/persona_routes.php");

        Route::middleware('web')
            ->group("$root/user_routes.php");

        Route::middleware('web')
            ->group("$root/term.php");
    }

    protected function mapApiRoutes()
    {
        $root = base_path('app/Core/Routes');
        Route::prefix('api/v1')
            ->middleware('api')
            ->group("$root/api/v1/user_api_routes.php");
    }
}
