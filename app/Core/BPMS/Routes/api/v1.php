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

use App\Core\BPMS\Http\Controllers\API\WorkflowFormController;
use App\Core\BPMS\Http\Controllers\API\WorkflowScreenController;
use Illuminate\Support\Facades\Route;

Route::prefix('workflow')
    ->name('api.workflow.')
    ->group(static function (): void {
        Route::get('{workflow:name_en}/form', [WorkflowFormController::class, 'prepareForm'])
            ->name('form')
        ;

        Route::post('{workflow:name_en}/store', [WorkflowFormController::class, 'store'])
            ->name('form.store')
        ;

        Route::get('{workflow:id}/load-more', [WorkflowScreenController::class, 'loadMoreTask'])
            ->can('view', 'workflow')
            ->name('loadMoreTask')
        ;
    });
