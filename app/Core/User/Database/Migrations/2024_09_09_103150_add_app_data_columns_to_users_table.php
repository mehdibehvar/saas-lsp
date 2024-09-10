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
        Schema::table('users', function (Blueprint $table) {
            $table->json('app_last_device')->nullable()->after('last_active_at');
            $table->timestamp('app_last_use_date')->nullable()->after('last_active_at');
            $table->timestamp('app_install_date')->nullable()->after('last_active_at');
            $table->dropColumn('created_at_fa');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['app_last_device', 'app_last_use_date', 'app_install_date']);
            $table->dateTime('created_at_fa')->nullable()->after('last_active_at');
        });
    }
};
