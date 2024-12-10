<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up()
    {
        Schema::table('salesflow_carts', function (Blueprint $table) {
            $table->unsignedBigInteger('creator_id')
                ->nullable()
                ->after('id');
            $table->foreign('creator_id', 'salesflow_carts_creator_foreign')
                ->on('users')
                ->references('id')
                ->nullOnDelete();
            $table->tinyInteger('type')
                ->index('cart_type_index')
                ->default(1)
                ->after('status')
                ->comment('1: cart, 2: proforma, 3: invoice')
            ;
            $table->boolean('is_installment')
                ->default(false)
                ->after('type')
            ;
            $table->dateTime('expires_at')
                ->nullable()
                ->after('try_pay_count')
            ;
        });
    }

    public function down()
    {
        Schema::table('salesflow_carts', function (Blueprint $table) {
            $table->dropColumn(['expires_at', 'is_installment']);
            $table->dropIndex('cart_type_index');
            $table->dropColumn('type');
            $table->dropForeign('salesflow_carts_creator_foreign');
            $table->dropColumn('creator_id');
        });
    }
};
