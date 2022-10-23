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
        Schema::create('persona_questions', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('category');
            $table->boolean('is_descriptive');
            $table->text('question')->nullable();
            $table->json('options');
            $table->enum('importance', ['high', 'medium', 'low'])->default('medium');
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
        Schema::dropIfExists('persona_questions');
    }
};
