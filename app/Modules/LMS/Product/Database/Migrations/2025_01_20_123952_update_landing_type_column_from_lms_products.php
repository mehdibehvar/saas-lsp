<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \Illuminate\Support\Facades\DB::table('lms_products')
            ->where('type', [\App\Modules\LMS\Product\Enums\ProductType::Webinar, \App\Modules\LMS\Product\Enums\ProductType::Conference])
            ->update(['landing_type' => \App\Modules\LMS\Product\Enums\ProductLandingType::Event]);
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
