<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\SalesFlow\Providers;

use App\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class SalesFlowRouteServiceProvider extends ServiceProvider
{
    protected $mapRoutesModule = [
        'Payment'    => ['v3'],
        'Cart'       => ['v3'],
        'Receivable' => ['v3'],
    ];

    public function boot(): void
    {
        parent::boot();
    }

    public function map(): void
    {
        $this->mapWebRoutes();
        $this->mapApiRoutes();
    }

    protected function mapWebRoutes(): void
    {
        Route::middleware('web')
            ->group(module_path('SalesFlow', 'Cart/Routes/web.php'))
        ;

        Route::middleware('web')
            ->group(module_path('SalesFlow', 'Payment/Routes/web.php'))
        ;

        Route::middleware('web')
            ->group(module_path('SalesFlow', 'Receivable/Routes/mg_route.php'))
        ;
    }

    protected function mapApiRoutes(): void
    {
        Route::prefix('api/v1')
            ->middleware('api')
            ->group(module_path('SalesFlow', 'Cart/Routes/api/v1.php'))
        ;

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(module_path('SalesFlow', 'Payment/Routes/api/v1.php'));
    }
}
