<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('bi_widgets', function (Blueprint $table) {
            $table->dropColumn(['allowed_roles', 'allowed_users']);
        });
    }

    public function down()
    {
        Schema::table('bi_widgets', function (Blueprint $table) {
            $table->json('allowed_roles');
            $table->json('allowed_users')->nullable();
        });
    }
};
