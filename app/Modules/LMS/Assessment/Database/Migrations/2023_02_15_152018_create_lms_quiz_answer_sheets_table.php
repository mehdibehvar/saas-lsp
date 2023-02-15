<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lms_quiz_answer_sheets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quiz_id');

            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->on('users')->references('id')->onDelete('cascade');

            $table->unsignedBigInteger('quiz_question_id')->nullable();
            $table->json('answers')->nullable();
            $table->unsignedSmallInteger('xp')->nullable();
            $table->unsignedSmallInteger('max_xp')->nullable()->default(0);
            $table->enum('status', ['pending', 'failed', 'passed'])->default('pending');
            $table->dateTime('terminated_at')->nullable();
            $table->boolean('is_time_up')->default(1);
            $table->dateTime('started_at');
            $table->dateTime('finished_at')->nullable();
            $table->dateTime('modified_at');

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
        Schema::dropIfExists('lms_quiz_answer_sheets');
    }
};
