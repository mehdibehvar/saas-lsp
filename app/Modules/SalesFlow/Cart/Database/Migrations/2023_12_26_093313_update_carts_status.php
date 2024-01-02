<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration
{
    public function up()
    {
        DB::statement("
                ALTER TABLE `salesflow_carts` CHANGE `status` `status` ENUM('draft', 'pending', 'paid')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }

    public function down()
    {
        DB::statement("
                ALTER TABLE `salesflow_carts` CHANGE `status` `status`
                    ENUM('draft', 'pending', 'paid', 'expired', 'failed', 'canceled')
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;
            ");
    }
};
