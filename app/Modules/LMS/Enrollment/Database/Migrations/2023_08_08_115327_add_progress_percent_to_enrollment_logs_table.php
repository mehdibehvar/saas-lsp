<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lms_enrollment_logs', function (Blueprint $table) {
            $table->unsignedTinyInteger('progress_percent')->nullable()->after('ip');

            $table->index(['product_item_id', 'enrollment_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lms_enrollment_logs', function (Blueprint $table) {
            $table->dropColumn('progress_percent');
            $table->dropIndex(['product_item_id', 'enrollment_id', 'user_id']);
        });
    }
};
