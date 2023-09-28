<?php

use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Enums\AnswerStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('quiz_answer_change_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('answer_id');
            $table->foreign('answer_id')
                ->on('quiz_answers')
                ->references('id')
                ->cascadeOnDelete();

            $table->json('answer');
            $table->text('corrected_answer')->nullable();
            $table->enum('status', array_column(AnswerStatus::cases(), 'value'))->index();
            $table->unsignedInteger('point')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quiz_answer_change_logs');
    }
};
