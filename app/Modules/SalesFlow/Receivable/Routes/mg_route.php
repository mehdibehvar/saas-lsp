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
use App\Http\Middleware\RequestModifierMiddleware;
use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;

Route::prefix('salesflow/invoice')
    ->middleware(['auth'])
    ->name('salesflow.invoice.')
    ->group(static function (): void {
        // Route::get('list', function () {
        //     /** @var \Illuminate\Http\JsonResponse $data */
        //     $data = resolve(\App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Admin\CartController::class)->index(
        //         request()
        //     );
            
        //     dd($data->getData());
        //     return WebResponse::view('modules.salesflow.invoice.list', ['invoices' => $data->getData()->result]);
        // })
        // ->middleware(RequestModifierMiddleware::class.':'.str_replace(',', '|*|', json_encode([
        //     'search' => 'type:2,3',
        //     'searchFields' => 'type:in',
        //     'searchJoin' => 'and',
        //     'includes' => 'user,coupon,items,items.entity',
        //     'withCount' => 'items'
        // ])))
        V3RoutesAdaptor::createRoute(
            'GET',
            'list',
            \App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Admin\CartController::class,
            'index',
            'modules.salesflow.invoice.list',
            [
                'search' => 'type:2,3',
                'searchFields' => 'type:in',
                'searchJoin' => 'and',
                'includes' => 'user,coupon,items,items.entity',
                'withCount' => 'items'
            ]
        )
        ->name('list');
    });
