<?php

declare(strict_types=1);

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

use App\Collections\V3RouteControllerCollection;
use App\DTOs\V3RouteControllerDTO;
use App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Admin\CartController;
use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;

Route::prefix('salesflow/invoice')
    ->middleware(['auth'])
    ->name('salesflow.invoice.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            method: 'GET',
            controllers: new V3RouteControllerCollection([
                 new V3RouteControllerDTO(
                     controller: CartController::class,
                     controllerMethod: 'index',
                     v3Params:             function () {
                         $filters = [
                             'search' => 'type:2,3;',
                             'searchFields' => 'type:in;',
                             'searchJoin' => 'and',
                             'includes' => 'creator,user,user.media,coupon,items.entity,payments.comments,comment,checkedBy',
                             'withCount' => 'items',
                             'orderBy' => 'created_at',
                             'sortedBy' => 'desc'
                         ];

                         $filter = request('tab', 'waiting');
                         if ($filter === 'waiting') {
                             $filters['customFilters'] = 'waiting';
                         } elseif ($filter === 'today') {
                             $filters['orderBy'] = 'payments|due_date;';
                             $filters['customFilters'] = 'today';
                         } elseif ($filter === 'delayed') {
                             $filters['orderBy'] = 'payments|due_date;';
                             $filters['sortedBy'] = 'asc';
                             $filters['customFilters'] = 'delayed';
                         }

                         if (request()->filled('s')) {
                             $search = request('s');
                             $filters['search'] .= "user.mobile:$search;user.email:$search;user.national_code:$search;user.username:$search;user.real_name:$search;user.display_name:$search;";
                             $filters['searchFields'] .= "user.mobile:like;user.email:like;user.national_code:like;user.username:like;user.real_name:like;user.display_name:like;";
                         }

                         return $filters;
                     }
                 ),
            ]),
            url: 'list',
            viewPath: 'modules.salesflow.invoice.list',
//            CartController::class,
//            'modules.salesflow.invoice.list',

        )
            ->name('list');
    });
