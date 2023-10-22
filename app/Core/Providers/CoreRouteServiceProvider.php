<?php

namespace App\Core\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

class CoreRouteServiceProvider extends ServiceProvider
{
    public function map()
    {
        $this->mapApiRoutes();

        $this->mapWebRoutes();
    }

    public function mapWebRoutes()
    {
        $routes = [
            'General/Routes/web.php',
            'Persona/Routes/persona.php',
            'ShortLink/Routes/shortlink.php',
            'User/Routes/user.php',
            'Access/Routes/role.php',
            'Term/Routes/term.php',
            'SeoRoutes/seo.php',
            'Comment/Routes/comment.php',
            'Attachment/Routes/attachment.php',
            'Authentication/Routes/web.php',
            'SuperType/Routes/super_types.php',
            'WpImporter/Routes/wp_importer.php',
            'Platform/Routes/platform.php',
            'Platform/Event/Routes/event.php',
            'Platform/Icon/Routes/web.php',
            'Platform/Quickbar/Routes/web.php',
            'Notification/Routes/web.php',
            'Announcement/Routes/web.php',
            'Location/Routes/location.php',
            'Bank/Routes/bank.php',
            'Quiz/Routes/web.php',
            'Attribute/Routes/attribute.php',
            'Bookmark/Routes/web.php',
            'Translator/Routes/web.php',
            'RelatedEntity/Routes/web.php',
            'BPMS/Routes/web.php',
            'CustomStatus/Routes/custom_statuses.php',
            'Brand/Routes/brand.php',
            'AutoAction/Routes/web.php',
        ];
        foreach ($routes as $route) {
            Route::middleware('web')
                ->group(core_path($route));
        }
    }

    protected function mapApiRoutes()
    {
        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('User/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Authentication/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Term/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Comment/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Location/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Bank/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('General/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Platform/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Notification/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Persona/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->withoutMiddleware(EnsureFrontendRequestsAreStateful::class)
            ->group(core_path('Attachment/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('RelatedEntity/Routes/api/v1.php'));

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('BPMS/Routes/api/v1.php'));
    }
}
