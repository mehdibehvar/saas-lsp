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
        Schema::create('lms_faculty', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->on('users')->references('id')->cascadeOnDelete();

            $table->enum('type', ['teacher', 'assistant', 'mentor']);
            $table->enum('level', ['junior', 'medior', 'senior'])->nullable();
            $table->json('resume')->nullable();
            $table->unsignedTinyInteger('status');
            $table->unsignedSmallInteger('quality_score')->nullable();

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
        Schema::dropIfExists('lms_faculty');
    }
};
