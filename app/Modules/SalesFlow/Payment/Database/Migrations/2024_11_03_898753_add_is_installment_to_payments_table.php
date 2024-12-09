<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up()
    {
        Schema::table('salesflow_payments', function (Blueprint $table) {
            $table->boolean('is_installment')
                ->index('payment_is_installment_index')
                ->default(0)
                ->after('status')
            ;
        });
    }

    public function down()
    {
        Schema::table('salesflow_payments', function (Blueprint $table) {
            $table->dropIndex('payment_is_installment_index');
            $table->dropColumn('is_installment');
        });
    }
};
