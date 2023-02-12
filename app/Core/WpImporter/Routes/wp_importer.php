<?php

use App\Core\WpImporter\Http\Controllers\WpImporterController;
use Illuminate\Support\Facades\Route;

Route::prefix('core/wp-importer')
    ->middleware('auth')
    ->group(function () {
        Route::get('', [WpImporterController::class, 'screen'])
            ->name('core.wp.importer');

        Route::post('store', [WpImporterController::class, 'store'])
            ->name('core.wp.importer.store');

        Route::post('update-timelines/{importSite}', [WpImporterController::class, 'updateTimelines'])
            ->name('core.wp.importer.updateTimelines');
    });
