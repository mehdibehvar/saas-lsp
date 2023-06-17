<?php

namespace App\Modules\Gamification\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class GamificationRouteServiceProvider extends ServiceProvider
{
    private string $badgeNamespace = 'modules\Gamification\Badge\Http\Controllers';
    private string $giftNamespace = 'modules\Gamification\Gift\Http\Controllers';

    public function boot()
    {
        parent::boot();
    }

    public function map()
    {
        $this->mapApiRoutes();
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

    public function mapApiRoutes()
    {
        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->badgeNamespace)
            ->group(module_path('Gamification', 'Badge/Routes/api/v1.php'));

        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->giftNamespace)
            ->group(module_path('Gamification', 'Gift/Routes/api/v1.php'));
    }
}
