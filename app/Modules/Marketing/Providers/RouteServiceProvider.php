<?php

namespace App\Modules\Marketing\Providers;

use App\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

class RouteServiceProvider extends ServiceProvider
{
    protected $mapRoutesModule = [
        'PromotionPosition' => ['v3'],
        'Campaign'          => ['v3'],
        'Banner'            => ['v3'],
    ];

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
        $routes = [
            'Banner/Routes/web.php',
            'PromotionPosition/Routes/web.php',
            'Seo/Routes/web.php',
            'Campaign/Routes/web.php',
        ];
        foreach ($routes as $route) {
            Route::middleware('web')
                ->group(module_path('Marketing', $route));
        }

        Route::middleware('web')
            ->group(module_path('marketing','PromotionPosition/Routes/mg_route.php'));
        ;
    }

    protected function mapApiRoutes()
    {
        Route::prefix('api/v1')
            ->middleware('api')
            ->group(module_path('Marketing', 'PromotionPosition/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->withoutMiddleware(EnsureFrontendRequestsAreStateful::class)
            ->group(module_path('Marketing', 'PageEditor/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(module_path('Marketing', 'Campaign/Routes/api/v1.php'));
    }
}
