<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('core_brand_contact_infos', function (Blueprint $table) {
            $table->unsignedBigInteger('brand_id')->after('order');

            $table->foreign('brand_id')
                ->references('id')
                ->on('core_brand_contact_infos')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('core_brand_contact_infos', function (Blueprint $table) {
            $table->dropForeign([
                'brand_id',
            ]);

            $table->dropColumn([
                'brand_id',
            ]);
        });
    }
};
