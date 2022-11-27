<?php

namespace Core\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class CoreRouteServiceProvider extends ServiceProvider
{
    public function map()
    {
        $this->mapWebRoutes();
    }

    public function mapWebRoutes()
    {
        $root = base_path('app/Core');
        Route::middleware('web')
            ->group("$root/Routes/mentor_routes.php");
        Route::middleware('web')
            ->group("$root/Routes/persona_routes.php");
        Route::middleware('web')
            ->group("$root/Routes/shortlink_routes.php");
    }
}
