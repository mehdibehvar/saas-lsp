<?php

use App\Core\Quiz\Enums\DifficultyLevel;
use App\Core\Quiz\Enums\QuestionType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('quiz_id');
            $table->foreign('quiz_id')
                ->on('quiz_quizzes')
                ->references('id')
                ->noActionOnDelete();

            $table->string('group',128)
                ->nullable()->comment('like mbti');

            $table->enum('type', array_column(QuestionType::cases(), 'value'))->nullable();
            $table->enum('difficulty_level', array_column(DifficultyLevel::cases(), 'value'))->nullable();

            $table->text('question')->nullable();
            $table->string('media', 256)->nullable();

            $table->text('answer_description')
                ->nullable()->comment('3 field (rich editor): text, video, voice');
            $table->json('payload')
                ->nullable()
                ->comment('options, max_length, max_range, allowed_repos, max_file_size, allowed_file_formats');

            $table->unsignedTinyInteger('max_point')
                ->default(1)->comment('Form 0 to 10');
            $table->unsignedTinyInteger('is_active')
                ->default(1);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quiz_questions');
    }
};
