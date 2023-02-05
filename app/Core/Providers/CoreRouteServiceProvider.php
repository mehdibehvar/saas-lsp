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
            ->group(core_path('Routes/mentor.php'));

        Route::middleware('web')
            ->group(core_path('Routes/persona.php'));

        Route::middleware('web')
            ->group(core_path('Routes/shortlink.php'));

        Route::middleware('web')
            ->group(core_path('Routes/user.php'));

        Route::middleware('web')
            ->group(core_path('Routes/role.php'));

        Route::middleware('web')
            ->group(core_path('Routes/term.php'));

        Route::middleware('web')
            ->group(core_path('Routes/seo.php'));

        Route::middleware('web')
            ->group(core_path('Routes/comment.php'));

        Route::middleware('web')
            ->group(core_path('Routes/attachment.php'));

        Route::middleware('web')
            ->group(core_path('Routes/entity_custom_types.php'));

        Route::middleware('web')
            ->group(core_path('Routes/setting.php'));

        Route::middleware('web')
            ->group(core_path('Routes/wp_importer.php'));
    }

    protected function mapApiRoutes()
    {
        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Routes/api/v1/user.php'));
    }
}
