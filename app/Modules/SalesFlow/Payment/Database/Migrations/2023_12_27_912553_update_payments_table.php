<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('salesflow_payments', function (Blueprint $table) {
            $table->json('error_messages')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('salesflow_payments', function (Blueprint $table) {
            $table->string('error_messages', 512)->nullable()->change();
        });
    }
};
