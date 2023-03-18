<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('accounting_records', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('from_id')->nullable();
            $table->foreign('from_id')
                ->on('users')
                ->references('id')
                ->onDelete('no action');

            $table->unsignedBigInteger('to_id')->nullable();
            $table->foreign('to_id')
                ->on('users')
                ->references('id')
                ->onDelete('no action');

            $table->unsignedBigInteger('coding_id');
            $table->foreign('coding_id')
                ->on('accounting_coding')
                ->references('id')
                ->onDelete('no action');

            $table->unsignedBigInteger('payment_id')->nullable();
            $table->foreign('payment_id')
                ->on('payments')
                ->references('id')
                ->onDelete('no action');

            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')
                ->on('accounting_records')
                ->references('id')
                ->onDelete('no action');

            $table->string('entity_type', 191)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->index([
                              'entity_type',
                              'entity_id',
                          ], 'accounting_records_entity_type_entity_id_index');

            $table->enum('type', ['income', 'expense'])->nullable()->index();
            $table->enum('status', ['temporary', 'permanent'])->index();
            $table->unsignedBigInteger('amount');
            $table->mediumText('description')->nullable();
            $table->timestamp('refunded_at')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('accounting_records');
    }
};
