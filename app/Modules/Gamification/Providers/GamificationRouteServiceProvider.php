<?php

namespace App\Modules\Gamification\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class GamificationRouteServiceProvider extends ServiceProvider
{
    public function boot()
    {
        parent::boot();
    }

    public function map()
    {
        //$this->mapApiRoutes();
        $this->mapWebRoutes();
    }

    protected function mapWebRoutes()
    {
        Route::middleware('web')
            ->group(module_path('Gamification', '/Shared/Routes/web.php'));

        Route::middleware('web')
            ->group(module_path('Gamification', '/Unit/Routes/web.php'));

        Route::middleware('web')
            ->group(module_path('Gamification', '/Gift/Routes/web.php'));

        Route::middleware('web')
            ->group(module_path('Gamification', '/Badge/Routes/web.php'));
    }
}
