<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lms_kata_questions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('product_item_id');
            $table->foreign('product_item_id')->on('lms_product_items')->references('id')->cascadeOnDelete();

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->on('lms_products')->references('id')->cascadeOnDelete();

            $table->json('questions');
            $table->unsignedBigInteger('answer_time');
            $table->boolean('has_score')->nullable();
            $table->unsignedBigInteger('max_score')->nullable();
            $table->boolean('is_active')->default(1);

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')->on('users')->references('id')->cascadeOnDelete();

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
        Schema::dropIfExists('lms_kata_questions');
    }
};
