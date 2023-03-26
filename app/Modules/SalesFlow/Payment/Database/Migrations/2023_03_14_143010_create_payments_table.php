<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('cart_id');
            $table->foreign('cart_id')
                ->on('carts')
                ->references('id')
                ->onDelete('no action');

            $table->unsignedBigInteger('gateway_id');
            $table->foreign('gateway_id')
                ->on('payment_gateways')
                ->references('id')
                ->onDelete('no action');

            $table->string('transaction_id', 512)->nullable();

            $table->unsignedBigInteger('amount');
            $table->string('authority', 255)->nullable();
            $table->string('card_number', 255)->nullable();
            $table->string('ref_id', 255)->nullable();
            $table->string('error_message', 512)->nullable();
            $table->unsignedTinyInteger('status')->nullable();
            $table->text('description')->nullable();
            $table->string('ip', 64);

            $table->timestamp('verified_at')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->foreign('verified_by')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
};
