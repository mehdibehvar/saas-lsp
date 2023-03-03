<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Modules\Survey\Enums\SurveyAnswersheetType;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('survey_answersheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_id');
            $table->foreignId('user_id')->nullable();
            // [ item_13 : {"type":"text", "value":"enteredValue(file|text|textArea)",options:[12,13,15],"is_correct":"0|1","score":5}, ... ]
            $table->json('answers');
            // Just for surveys type
            $table->json('candidate_scores')->nullable();
            // Just for quiz type
            $table->integer('max_score')->nullable();
            // Just for quiz type
            $table->integer('score')->nullable();
            // Just for quiz type
            $table->boolean('is_passed')->nullable();
            $table->tinyInteger('status')->default(SurveyAnswersheetType::InProgress->value);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('last_answer_at')->nullable();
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
        Schema::dropIfExists('survey_answersheets');
    }
};
