<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::table('hlms_user_sections', function (Blueprint $table) {
            $table->dropConstrainedForeignId('subscription_id');

            $table->unsignedBigInteger('enrollment_id')->after('user_id');
            $table->foreign('enrollment_id')
                ->on('lms_enrollments')
                ->references('id')
                ->noActionOnDelete();
        });
    }

    public function down()
    {
        Schema::table('hlms_user_sections', function (Blueprint $table) {
            $table->dropConstrainedForeignId('enrollment_id');

            $table->unsignedBigInteger('subscription_id');
            $table->foreign('subscription_id')
                ->on('hlms_subscriptions')
                ->references('id')
                ->noActionOnDelete();
        });
    }
};
