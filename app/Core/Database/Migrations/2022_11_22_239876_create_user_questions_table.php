<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_questions', function (Blueprint $table) {
            $table->id();

            $table->enum('category', ['persona', 'mbti']);
            $table->unsignedTinyInteger('is_descriptive');
            $table->string('question', 4096)->nullable();
            $table->json('options');
            $table->unsignedTinyInteger('point')->default(1)
                ->comment('Form 0 to 10');
            $table->unsignedTinyInteger('is_active')->default(1);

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
        Schema::dropIfExists('user_questions');
    }
};
