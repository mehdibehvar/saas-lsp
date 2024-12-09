<?php

namespace App\Modules\SalesFlow\Providers;

use App\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class SalesFlowRouteServiceProvider extends ServiceProvider
{
    protected $mapRoutesModule = [
        'Payment' => ['v3'],
        'Cart' => ['v3'],
        'Receivable' => ['v3'],
    ];

    public function boot()
    {
        parent::boot();
    }

    public function map()
    {
        $this->mapWebRoutes();
        $this->mapApiRoutes();
    }

    protected function mapWebRoutes()
    {
        Route::middleware('web')
            ->group(module_path('SalesFlow', 'Cart/Routes/web.php'));

        Route::middleware('web')
            ->group(module_path('SalesFlow', 'Payment/Routes/web.php'));

        Route::middleware('web')
            ->group(module_path('SalesFlow', 'Receivable/Routes/mg_route.php'));
    }

    protected function mapApiRoutes()
    {
        Route::prefix('api/v1')
            ->middleware('api')
            ->group(module_path('SalesFlow', 'Cart/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(module_path('SalesFlow', 'Payment/Routes/api/v1.php'));
    }
}
