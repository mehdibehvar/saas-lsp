<?php

namespace App\Modules\SalesFlow\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class SalesFlowRouteServiceProvider extends ServiceProvider
{

    private string $cartNamespace = 'modules\SalesFlow\Cart\Http\Controllers';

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
    }

    protected function mapApiRoutes()
    {
        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->cartNamespace)
            ->group(module_path('SalesFlow', 'Cart/Routes/api/v1.php'));
    }
}
