<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('salesflow_payments', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('cart_id');
            $table->foreign('cart_id')
                ->on('salesflow_carts')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('gateway_id');
            $table->foreign('gateway_id')
                ->on('salesflow_payment_gateways')
                ->references('id')
                ->noActionOnDelete();

            $table->string('transaction_id', 512)->nullable();

            $table->unsignedBigInteger('amount');
            $table->string('authority', 255)->nullable();
            $table->string('card_number', 255)->nullable();
            $table->string('ref_id', 255)->nullable();
            $table->string('error_message', 512)->nullable();
            $table->unsignedTinyInteger('status')->nullable();
            $table->text('description')->nullable();
            $table->string('ip', 32);

            $table->timestamp('verified_at')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->foreign('verified_by')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('salesflow_payments');
    }
};
