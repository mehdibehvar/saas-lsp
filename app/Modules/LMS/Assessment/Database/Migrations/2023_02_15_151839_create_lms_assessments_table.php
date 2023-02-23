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
        Schema::create('lms_assessments', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->on('users')->references('id')->onDelete('cascade');

            $table->unsignedBigInteger('subscription_id');
            $table->foreign('subscription_id')->on('lms_subscriptions')->references('id')->onDelete('cascade');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->on('lms_products')->references('id')->onDelete('cascade');

            $table->unsignedBigInteger('current_step_id')->nullable()->default(0);
            $table->unsignedSmallInteger('tries')->nullable()->default(0);
            $table->unsignedSmallInteger('xp')->nullable()->default(0);
            $table->unsignedTinyInteger('type');
            $table->unsignedTinyInteger('step');
            $table->dateTime('finished_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lms_assessments');
    }
};
