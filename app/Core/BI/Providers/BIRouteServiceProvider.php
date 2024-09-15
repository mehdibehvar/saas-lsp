<?php

namespace App\Core\BI\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class BIRouteServiceProvider extends ServiceProvider
{
    public function boot()
    {
        parent::boot();
    }

    public function map()
    {
        $this->mapWebRoutes();
        $this->mapChannelRoutes();
    }

    protected function mapWebRoutes()
    {
        Route::middleware('web')
            ->group(core_path('BI/Routes/web.php'));
    }

    protected function mapChannelRoutes()
    {
        require core_path('BI/Routes/channels.php');
    }
}
