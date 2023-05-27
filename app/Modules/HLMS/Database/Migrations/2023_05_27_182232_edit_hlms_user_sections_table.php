<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up()
    {
        Schema::table('hlms_user_sections', function (Blueprint $table) {
            $table->unsignedBigInteger('module_id')->nullable()->after('subscription_id');
            $table->foreign('module_id')
                ->on('hlms_modules')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('lesson_id')->nullable()->after('subscription_id');
            $table->foreign('lesson_id')
                ->on('hlms_lessons')
                ->references('id')
                ->noActionOnDelete();
        });
    }

    public function down()
    {
        Schema::table('hlms_user_sections', function (Blueprint $table) {
            $table->dropConstrainedForeignId('module_id');
            $table->dropConstrainedForeignId('lesson_id');
        });
    }
};
