<?php

namespace App\Modules\SalesFlow\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public function boot()
    {
        parent::boot();
    }

    public function map()
    {
        $this->mapWebRoutes();
    }

    protected function mapWebRoutes()
    {
        //Route::middleware('web')
        //    ->group(module_path('SalesFlow', '/Routes/web.php'));
    }
}
