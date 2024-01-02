<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up()
    {
        Schema::table('salesflow_carts', function (Blueprint $table) {
            $table->unsignedInteger('try_pay_count')
                ->after('ip')
                ->default(0);
        });
    }

    public function down()
    {
        Schema::table('salesflow_carts', function (Blueprint $table) {
            $table->dropColumn('try_pay_count');
        });
    }
};
