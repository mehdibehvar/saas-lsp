<?php

use App\Modules\LMS\Product\Enums\ProductType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $comment = ProductType::migrationComment();
        DB::statement("ALTER TABLE `lms_products` CHANGE `type` `type` TINYINT UNSIGNED NOT NULL COMMENT '$comment';");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
};
