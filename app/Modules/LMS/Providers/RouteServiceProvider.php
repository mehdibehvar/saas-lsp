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

namespace App\Modules\LMS\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The module namespace to assume when generating URLs to actions.
     *
     * @var string
     */
    protected $sharedNamespace = 'modules\LMS\Shared\Http\Controllers';

    protected $productNamesapce = 'modules\LMS\Product\Http\Controllers';

    protected $assessmentNamespace = 'modules\LMS\Assessment\Http\Controllers';

    protected $enrollmentNamespace = 'modules\LMS\Enrollment\Http\Controllers';

    protected $facultyNamespace = 'modules\LMS\Faculty\Http\Controllers';

    protected $qcNamespace = 'modules\LMS\QC\Http\Controllers';

    /**
     * Called before routes are registered.
     *
     * Register any model bindings or pattern based filters.
     */
    public function boot(): void
    {
        parent::boot();
    }

    /**
     * Define the routes for the application.
     */
    public function map(): void
    {
        $this->mapApiRoutes();

        $this->mapWebRoutes();
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     */
    protected function mapWebRoutes(): void
    {
        Route::middleware('web')
            ->namespace($this->productNamesapce)
            ->group(module_path('LMS', 'Product/Routes/web.php'))
        ;

        Route::middleware('web')
            ->namespace($this->assessmentNamespace)
            ->group(module_path('LMS', 'Assessment/Routes/web.php'))
        ;

        Route::middleware('web')
            ->namespace($this->enrollmentNamespace)
            ->group(module_path('LMS', 'Enrollment/Routes/web.php'))
        ;

        Route::middleware('web')
            ->namespace($this->facultyNamespace)
            ->group(module_path('LMS', 'Faculty/Routes/web.php'))
        ;

        Route::middleware('web')
            ->namespace($this->qcNamespace)
            ->group(module_path('LMS', 'QC/Routes/web.php'))
        ;

        Route::middleware('web')
            ->namespace($this->sharedNamespace)
            ->group(module_path('LMS', 'Shared/Routes/web.php'))
        ;
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     */
    protected function mapApiRoutes(): void
    {
        Route::prefix('api/v1')
            ->middleware('api')
            ->namespace($this->productNamesapce)
            ->group(module_path('LMS', 'Product/Routes/api/v1/product.php'))
        ;

        Route::prefix('api/v1')
            ->middleware('api')
            ->namespace($this->productNamesapce)
            ->group(module_path('LMS', 'Product/Routes/api/v1/career_path.php'))
        ;

        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->assessmentNamespace)
            ->group(module_path('LMS', 'Assessment/Routes/api/v1.php'))
        ;

        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->enrollmentNamespace)
            ->group(module_path('LMS', 'Enrollment/Routes/api/v1.php'))
        ;

        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->facultyNamespace)
            ->group(module_path('LMS', 'Faculty/Routes/api/v1.php'))
        ;

        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->qcNamespace)
            ->group(module_path('LMS', 'QC/Routes/api/v1.php'))
        ;

        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->sharedNamespace)
            ->group(module_path('LMS', 'Shared/Routes/web.php'))
        ;

        Route::prefix('api/client/v3/lms/product/')
            ->middleware('api')
            ->name('lms.')
            ->group(module_path('LMS', 'Product/Routes/api/client/v3.php'))
        ;
        Route::prefix('api/admin/v3/lms/product/')
            ->middleware('api')
            ->name('lms.')
            ->group(module_path('LMS', 'Product/Routes/api/admin/v3.php'));
    }
}
