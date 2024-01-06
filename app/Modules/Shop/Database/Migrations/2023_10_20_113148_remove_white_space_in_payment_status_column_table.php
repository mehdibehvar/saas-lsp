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

use App\Modules\Shop\Enums\OrderPaymentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $query = DB::table('migrations')
            ->where('migration', 'like', '%2023_10_21_113148_add_payment_status_column_to_shop_orders_table%');
        $row = $query->first();

        if ($row !== null) {
            $query->update([
                    'migration' => '2023_10_21_113148_add_payment_status_column_to_shop_orders_table'
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $query = DB::table('migrations')
            ->where('migration', 'like', '%2023_10_21_113148_add_payment_status_column_to_shop_orders_table%');
        $row = $query->first();

        if ($row !== null) {
            $query->update([
                'migration' => '2023_10_21_113148_add_payment_status_column_to_shop_orders_table '
            ]);
        }
    }
};
