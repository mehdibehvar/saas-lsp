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

use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Support\Facades\Route;

Route::prefix('salesflow/invoice')
    ->middleware(['auth'])
    ->name('salesflow.invoice.')
    ->group(static function (): void {
        Route::get('list', function () {
            /** @var \Illuminate\Http\JsonResponse $data */
            $data = resolve(\App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Admin\CartController::class)->index(
                request()->merge([
                    'search' => 'user_id:5510;id:1',
                    'searchFields' => 'user_id:=',
                    'searchJoin' => 'and',
                    'includes' => 'user'
                ])
            );

            dd($data->getData()->result);
            return WebResponse::view('modules.salesflow.invoice.list', $data->getData()->result);
        })->name('list');
    });
