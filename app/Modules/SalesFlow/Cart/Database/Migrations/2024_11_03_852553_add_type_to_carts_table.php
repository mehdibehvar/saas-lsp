<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up()
    {
        Schema::table('salesflow_carts', function (Blueprint $table) {
            $table->tinyInteger('type')
                ->index('cart_type_index')
                ->default(1)
                ->after('status')
                ->comment('1: cart, 2: proforma, 3: invoice')
            ;
        });
    }

    public function down()
    {
        Schema::table('salesflow_carts', function (Blueprint $table) {
            $table->dropIndex('cart_type_index');
            $table->dropColumn('type');
        });
    }
};
