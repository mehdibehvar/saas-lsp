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
        DB::statement("
DELETE sc, so, sp
FROM salesflow_carts sc
         JOIN shop_orders so ON sc.id = so.cart_id
         JOIN salesflow_payments sp ON sc.id = sp.cart_id
WHERE sc.id IN (
    SELECT sci.cart_id
    FROM salesflow_cart_items sci
    WHERE sci.entity_type = 'shop_products' AND sci.entity_id NOT IN (
        SELECT id FROM shop_products WHERE deleted_at IS NOT NULL
    )
);
");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
