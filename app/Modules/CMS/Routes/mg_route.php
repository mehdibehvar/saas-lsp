<?php

use App\Modules\CMS\Http\Controllers\API\V3\Admin\PostController;
use App\Modules\CMS\Http\Controllers\API\V3\Admin\HookController;
use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;

//TODO: This file will be deleted after completing the migration to the API server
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
            function () {
                return [
                    'includes' => 'author,personas,categories,tags',
                ];
            }
        )
        ->name('edit');
    });

    Route::prefix('cms/post')
    ->middleware(['auth'])
    ->name('cms.hook.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            'GET',
            'related-hooks',
            HookController::class,
            'show',
            'modules.cms.post.partials._hooks-tab',
            function () {
                return [
                    'customFilters' => 'related-hooks',
                ];
            }
        )
        ->name('relatedHooks');
    });