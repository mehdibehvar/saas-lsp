<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hlms_subscriptions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('course_id');
            $table->foreign('course_id')
                ->on('hlms_courses')
                ->references('id')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('pay_amount');
            $table->json('payload')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamp('expires_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hlms_subscriptions');
    }
};
