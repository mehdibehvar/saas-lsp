<?php

use App\Core\Quiz\Enums\AnswersheetStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('quiz_answers', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('quiz_id');
            $table->foreign('quiz_id')
                ->on('quiz_quizzes')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('answersheet_id');
            $table->foreign('answersheet_id')
                ->on('quiz_answersheets')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('question_id');
            $table->foreign('question_id')
                ->on('quiz_questions')
                ->references('id')
                ->noActionOnDelete();

            $table->json('answer');
            $table->boolean('is_correct')->nullable();
            $table->unsignedInteger('point')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quiz_answers');
    }
};
