<?php

namespace App\Core\Providers;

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
            ->group(core_path('Mentor/Routes/mentor.php'));

        Route::middleware('web')
            ->group(core_path('Persona/Routes/persona.php'));

        Route::middleware('web')
            ->group(core_path('Shortlinks/Routes/shortlink.php'));

        Route::middleware('web')
            ->group(core_path('User/Routes/user.php'));

        Route::middleware('web')
            ->group(core_path('Access/Routes/role.php'));

        Route::middleware('web')
            ->group(core_path('Term/Routes/term.php'));

        Route::middleware('web')
            ->group(core_path('/SeoRoutes/seo.php'));

        Route::middleware('web')
            ->group(core_path('Comment/Routes/comment.php'));

        Route::middleware('web')
            ->group(core_path('Attachment/Routes/attachment.php'));

        Route::middleware('web')
            ->group(core_path('EntityCustomTypes/Routes/entity_custom_types.php'));

        Route::middleware('web')
            ->group(core_path('WpImporter/Routes/wp_importer.php'));
    }

    protected function mapApiRoutes()
    {
        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Routes/api/v1/user.php'));
    }
}
