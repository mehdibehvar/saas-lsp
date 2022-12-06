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
        Route::middleware('web')
            ->group(core_path('Routes/mentor_routes.php'));

        Route::middleware('web')
            ->group(core_path('Routes/persona_routes.php'));

        Route::middleware('web')
            ->group(core_path('Routes/user_routes.php'));

        Route::middleware('web')
            ->group(core_path("Routes/term.php"));
    }

    protected function mapApiRoutes()
    {
        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Routes/api/v1/user_api_routes.php'));
    }
}
