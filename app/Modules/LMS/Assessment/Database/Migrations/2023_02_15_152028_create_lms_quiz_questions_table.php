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
        Schema::create('lms_quiz_questions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('product_item_id')->nullable();
            $table->foreign('product_item_id')->on('lms_product_items')->references('id')->onDelete('cascade');

            $table->unsignedBigInteger('product_id')->nullable();
            $table->foreign('product_id')->on('lms_products')->references('id')->onDelete('cascade');

            $table->text('question');
            $table->json('options');
            $table->text('correct_answer_description')->nullable();
            $table->enum('difficulty_level', ['easy', 'normal', 'hard', 'challenging']);
            $table->boolean('is_active')->default(1);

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
        Schema::dropIfExists('lms_quiz_questions');
    }
};
