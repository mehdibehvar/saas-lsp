<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{
    public function up()
    {
        Schema::table('salesflow_coupons', function (Blueprint $table) {
            $table->unsignedInteger('limit_per_user')->default(1)
                ->after('is_grouped');

            $table->string('owner_type', 191)->nullable()
                ->after('is_grouped')
                ->comment('The entity type that belongs to the coupon');
            $table->unsignedBigInteger('owner_id')->nullable()
                ->after('is_grouped')
                ->comment('The entity id that belongs to the coupon');

            $table->unsignedInteger('min_cart_price')->default(0)->change();

            $table->index(['owner_type', 'owner_id'], 'salesflow_coupons_owner_index');
        });
    }

    public function down()
    {
        Schema::table('salesflow_coupons', function (Blueprint $table) {
            $table->dropIndex('salesflow_coupons_owner_index');
            $table->unsignedInteger('min_cart_price')->nullable()->change();
            $table->dropColumn(['owner_id', 'owner_type', 'limit_per_user']);
        });
    }
};
