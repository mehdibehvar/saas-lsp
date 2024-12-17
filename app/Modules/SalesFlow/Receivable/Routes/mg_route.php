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
            request()->headers->set('X-Requested-With', 'XMLHttpRequest');
            /** @var \Illuminate\Http\JsonResponse $data */
            $data = resolve(\App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Admin\CartController::class)->index(
                request()->merge([
                    'search' => 'type:2,3',
                    'searchFields' => 'type:in',
                    'searchJoin' => 'and',
                    'includes' => 'user,coupon,items.entity',
                    'withCount' => 'items'
                ])
            );

            return WebResponse::view('modules.salesflow.invoice.list', ['invoices' => $data->getData()->result]);
        })->name('list');
    });
