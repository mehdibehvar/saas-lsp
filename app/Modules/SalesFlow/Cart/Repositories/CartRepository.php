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

namespace App\Modules\SalesFlow\Cart\Repositories;

use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\SalesFlow\Receivable\Criteria\InvoiceDelayedCriteria;
use App\Modules\SalesFlow\Receivable\Criteria\InvoiceTodayCriteria;
use App\Modules\SalesFlow\Receivable\Criteria\InvoiceWaitingCriteria;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\DB;

class CartRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'user_id' => '=',
        'items_count' => 'like',
        'status' => 'in',
        'type' => 'in',
        'source_device' => 'in',
        'ip' => 'like',
        'user.mobile' => 'like',
        'user.email' => 'like',
        'user.national_code' => 'like',
        'user.username' => 'like',
        'user.real_name' => 'like',
        'user.display_name' => 'like',
        'payments.due_date' => '=',
        'payments.status' => 'in',
        'created_at' => '=',
    ];

    protected array $customFilters = [
        'delayed' => InvoiceDelayedCriteria::class,
        'waiting' => InvoiceWaitingCriteria::class,
        'today' => InvoiceTodayCriteria::class,
    ];

    public function model()
    {
        return Cart::class;
    }

    public function getCountOfMenu(): object
    {
        return DB::table('salesflow_carts')
            ->selectRaw('
                COUNT(*) AS total,
                SUM(CASE WHEN DATE(salesflow_payments.due_date) = DATE(NOW()) THEN 1 ELSE 0 END) AS today,
                SUM(CASE WHEN DATE(salesflow_payments.due_date) < DATE(NOW()) THEN 1 ELSE 0 END) AS delayed_cnt,
                SUM(CASE WHEN TIMESTAMPDIFF(HOUR, salesflow_payments.created_at, NOW()) <= 24 THEN 1 ELSE 0 END) AS Newest24H
            ')
            ->join('salesflow_payments', function ($join) {
                $join->on('salesflow_payments.cart_id', '=', 'salesflow_carts.id')
                    ->whereNull('salesflow_payments.deleted_at');
            })
            ->whereIn('salesflow_carts.type', [CartType::PROFORMA, CartType::INVOICE])
            ->whereNull('salesflow_carts.deleted_at')
            ->first();
    }
}
