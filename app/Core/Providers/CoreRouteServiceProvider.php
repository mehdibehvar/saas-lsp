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

namespace App\Core\Providers;

use App\Core\Quiz\Http\Middlewares\QuizAccessMiddleware;
use App\Http\Middleware\SetAPIGuard;
use App\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

class CoreRouteServiceProvider extends ServiceProvider
{
    protected $mapRoutesModule = [
        'Brand'     => ['v3'],
        'Attribute' => ['v3'],
        'Platform'  => ['v3'],
        'Term'      => ['v3'],
        'Media'     => ['v3'],
        'BPMS'      => ['v3'],
        'Notify'    => ['v3'],
        'Location'  => ['v3'],
        'Comment'  => ['v3'],
    ];

    public function boot(): void
    {
        parent::boot();
        $this->app['router']->aliasMiddleware('quiz-access', QuizAccessMiddleware::class);
    }

    public function map(): void
    {
        $this->mapApiRoutes();

        $this->mapWebRoutes();
    }

    public function mapWebRoutes(): void
    {
        $routes = [
            'General/Routes/web.php',
            'Persona/Routes/web.php',
            'ShortLink/Routes/web.php',
            'User/Routes/web.php',
            'Access/Routes/web.php',
            'Term/Routes/web.php',
            'Comment/Routes/web.php',
            'Attachment/Routes/web.php',
            'SuperType/Routes/web.php',
            'WpImporter/Routes/web.php',
            'Platform/Routes/web.php',
            'Platform/Event/Routes/web.php',
            'Platform/Icon/Routes/web.php',
            'Platform/Quickbar/Routes/web.php',
            'Notify/Routes/web.php',
            'Announcement/Routes/web.php',
            'Location/Routes/web.php',
            'Bank/Routes/web.php',
            'Attribute/Routes/web.php',
            'Bookmark/Routes/web.php',
            'Translator/Routes/web.php',
            'RelatedEntity/Routes/web.php',
            'BPMS/Routes/web.php',
            'CustomStatus/Routes/web.php',
            'Brand/Routes/web.php',
            'AutoAction/Routes/web.php',
            'Media/Routes/web.php',
            'Switcher/Routes/web.php',
        ];

        foreach ($routes as $route) {
            Route::middleware('web')
                ->group(core_path($route))
            ;
        }
    }

    protected function mapApiRoutes(): void
    {
        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('User/Routes/api/v1.php'))
        ;

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Term/Routes/api/v1.php'))
        ;

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Comment/Routes/api/v1.php'))
        ;

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Location/Routes/api/v1.php'))
        ;

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Bank/Routes/api/v1.php'))
        ;

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('General/Routes/api/v1.php'))
        ;

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Platform/Routes/api/v1.php'))
        ;

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Notify/Routes/api/v1.php'))
        ;

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('Persona/Routes/api/v1.php'))
        ;

        Route::prefix('api/v1')
            ->middleware('api')
            ->withoutMiddleware(EnsureFrontendRequestsAreStateful::class)
            ->group(core_path('Attachment/Routes/api/v1.php'))
        ;

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('RelatedEntity/Routes/api/v1.php'))
        ;

        Route::prefix('api/v1')
            ->middleware('api')
            ->group(core_path('BPMS/Routes/api/v1.php'))
        ;

        Route::prefix('api/v3')
            ->middleware('api')
            /**
             * The SetAPIGuard middleware modifies the Auth guard to use the API guard,
             * which results in an exception being thrown because the `login` method is
             * not implemented in the API guard.
             */
            ->withoutMiddleware(SetAPIGuard::class)
            ->group(core_path('User/Routes/api/client/v3.php'));

        Route::prefix('api/admin/v3')
            ->middleware('api')
            ->group(core_path('User/Routes/api/admin/v3.php'));
    }
}
