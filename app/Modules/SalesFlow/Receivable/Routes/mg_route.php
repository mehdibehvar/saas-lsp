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

use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;

Route::prefix('salesflow/invoice')
    ->middleware(['auth'])
    ->name('salesflow.invoice.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            'GET',
            'list',
            \App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Admin\CartController::class,
            'index',
            'modules.salesflow.invoice.list',
            function () {
                $filters = [
                    'search' => 'type:2,3;',
                    'searchFields' => 'type:in;',
                    'searchJoin' => 'and',
                    'includes' => 'creator,user,coupon,items.entity,payments.comments',
                    'withCount' => 'items',
                    'orderBy' => 'created_at',
                    'sortedBy' => 'desc'
                ];

                if (request()->filled('s')) {
                    $search = request('s');
                    $filters['search'] .= "user.mobile:$search;user.email:$search;user.national_code:$search;user.username:$search;user.real_name:$search;user.display_name:$search;";
                    $filters['searchFields'] .= "user.mobile:like;user.email:like;user.national_code:like;user.username:like;user.real_name:like;user.display_name:like;";
                    $filters['searchJoin'] = 'or';
                }

                request()->mergeIfMissing(['tab' => 'waiting']);
                if (request()->filled('tab')) {
                    $filter = request('tab', 'waiting');
                    if ($filter === 'waiting') {
                        $filters['search'] = 'type:2;status:draft';
                        $filters['searchFields'] = 'type:=;status:=;';
                    } elseif ($filter === 'today') {
                        $filters['orderBy'] = 'payments|due_date';
                        $filters['search'] .= 'payments.due_date:today';
                        $filters['searchFields'] .= 'payments.due_date:between';
                    } elseif ($filter === 'delayed') {
                        $filters['orderBy'] = 'payments|due_date';
                        $filters['sortedBy'] = 'asc';
                        $filters['search'] .= 'payments.due_date:'.now()->startOfDay()->toDateTimeLocalString();
                        $filters['searchFields'] .= 'payments.due_date:<';
                    } elseif ($filter === 'new') {
                        $filters['orderBy'] = 'created_at';
                        $filters['search'] .= 'created_at:'.now()->subDay()->toDateTimeLocalString();
                        $filters['searchFields'] .= 'created_at:>';
                    }
                }

                return $filters;
            }
        )
            ->name('list');
    });
