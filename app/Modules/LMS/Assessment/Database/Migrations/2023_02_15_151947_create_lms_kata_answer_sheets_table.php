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
        Schema::create('lms_kata_answer_sheets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kata_id');

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->on('users')->references('id')->onDelete('cascade');

            $table->json('answers')->nullable();
            $table->unsignedSmallInteger('xp')->default(0);
            $table->unsignedSmallInteger('max_xp')->nullable();

            $table->unsignedBigInteger('scored_by')->nullable();
            $table->foreign('scored_by')->on('users')->references('id')->onDelete('cascade');

            $table->text('score_note')->nullable();
            $table->dateTime('scored_at')->nullable();
            $table->unsignedTinyInteger('status');
            $table->boolean('is_time_up')->nullable()->default(1);
            $table->string('report_url')->nullable();
            $table->dateTime('started_at');
            $table->dateTime('finished_at')->nullable();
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
        Schema::dropIfExists('lms_kata_answer_sheets');
    }
};
