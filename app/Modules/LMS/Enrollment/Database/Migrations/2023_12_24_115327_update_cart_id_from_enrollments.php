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

use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    public function up(): void
    {
        DB::table('lms_enrollments')
            ->select([
                'lms_enrollments.id as id',
                'salesflow_carts.id as cart_id',
                'salesflow_carts.status as status',
            ])
            ->join('salesflow_carts', static function (JoinClause $query): void {
                $query->on('lms_enrollments.user_id', '=', 'salesflow_carts.user_id')
                    ->where('status', '=', CartStatus::PAID->value)
                ;
            })
            ->join('salesflow_cart_items', static function (JoinClause $query): void {
                $query->on('salesflow_carts.id', '=', 'salesflow_cart_items.cart_id')
                    ->on('lms_enrollments.entity_type', '=', 'salesflow_cart_items.entity_type')
                    ->on('lms_enrollments.entity_id', '=', 'salesflow_cart_items.entity_id')
                ;
            })
            ->orderBy('lms_enrollments.id')
            ->chunk(
                100,
                static function ($results): void {
                    foreach ($results as $result) {
                        DB::table('lms_enrollments')
                            ->where('id', '=', $result->id)
                            ->update([
                                'cart_id' => $result->cart_id,
                            ])
                        ;
                    }
                }
            )
        ;
    }

    public function down(): void
    {
    }
};
