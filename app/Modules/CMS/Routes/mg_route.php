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

use App\Modules\CMS\Http\Controllers\API\V3\Admin\HookController;
use App\Modules\CMS\Http\Controllers\API\V3\Admin\PostController;
use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;

// TODO: This file will be deleted after completing the migration to the API server
Route::prefix('cms/post')
    ->middleware(['auth'])
    ->name('cms.post.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            'GET',
            '{identifier}/edit/{field?}',
            PostController::class,
            'show',
            'modules.cms.post.form',
            static function () {
                return [
                    'includes' => 'author,personas,categories,tags',
                ];
            }
        )
            ->name('edit')
        ;
    })
;

Route::prefix('cms/hook')
    ->middleware(['auth'])
    ->name('cms.hook.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            'GET',
            'related-hooks',
            HookController::class,
            'index',
            'modules.cms.post.partials._hooks-tab',
            static function () {
                return [
                    'customFilters' => 'related-hooks',
                ];
            }
        )
            ->name('relatedHooks')
        ;
    });
