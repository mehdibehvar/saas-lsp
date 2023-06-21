<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hlms_user_sections', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('subscription_id');
            $table->foreign('subscription_id')
                ->on('hlms_subscriptions')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('section_id');
            $table->foreign('section_id')
                ->on('hlms_sections')
                ->references('id')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('course_id');
            $table->foreign('course_id')
                ->on('hlms_courses')
                ->references('id')
                ->cascadeOnDelete();

            $table->string('ip', 32)->nullable();
            $table->json('payload')->nullable();

            $table->timestamp('completed_at')->nullable();
            $table->softDeletes();
            $table->timestamp('visited_at')->useCurrent()->nullable();
            $table->timestamp('updated_at')->useCurrent()->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hlms_user_sections');
    }
};
