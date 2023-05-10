<?php

use App\Core\Quiz\Enums\DifficultyLevel;
use App\Core\Quiz\Enums\QuizType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('quiz_quizzes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->string('entity_type',256);
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->unique(['entity_type', 'entity_id'], 'quiz_quizzes_entity_type_entity_id_unique');

            $table->enum('type', array_column(QuizType::cases(), 'value'))
                ->comment("multi_choice:['multi_choice','likert']  descriptive:['descriptive','repository','file']  hybrid:all")
                ->default(QuizType::Hybrid->value);

            $table->enum('difficulty_level', array_column(DifficultyLevel::cases(), 'value'))->nullable();
            $table->integer('max_duration')
                ->comment('in seconds')->nullable();

            $table->boolean('is_wrapper')->default(0)
                ->comment('if 1 hide > difficulty_level, max_duration, max_point');

            $table->boolean('is_active')->default(1);
            $table->unsignedTinyInteger('max_point')->nullable()
                ->comment('CounterCache: some of questions max_points');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quiz_quizzes');
    }
};
