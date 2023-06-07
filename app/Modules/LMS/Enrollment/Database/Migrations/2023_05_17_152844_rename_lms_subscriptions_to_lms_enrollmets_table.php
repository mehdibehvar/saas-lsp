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
        Schema::create('lms_enrollments', function (Blueprint $table) {
            $table->id();
            $table->string('hash', 64)->nullable()->unique();
            $table->unsignedTinyInteger('type')->nullable();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->on('users')->references('id')->cascadeOnDelete();

            $table->string('entity_type');
            $table->unsignedBigInteger('entity_id');

            $table->unsignedBigInteger('organization_id')->nullable();
            $table->foreign('organization_id')->on('org_organizations')->references('id')->cascadeOnDelete();

            $table->text('description')->nullable();
            $table->unsignedBigInteger('pay_amount')->nullable();

            $table->unsignedBigInteger('cart_id')->nullable();
            $table->foreign('cart_id')->on('salesflow_carts')->references('id')->cascadeOnDelete();

            $table->unsignedTinyInteger('access_percent')->nullable();
            $table->unsignedTinyInteger('progress_percent')->default(0)->nullable();
            $table->json('payload')->nullable();
            $table->boolean('is_active');
            $table->dateTime('expiration_date')->nullable();
            $table->dateTime('support_expiration_date')->nullable();
            $table->dateTime('refunded_at')->nullable();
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
        Schema::dropIfExists('lms_enrollments');
    }
};
