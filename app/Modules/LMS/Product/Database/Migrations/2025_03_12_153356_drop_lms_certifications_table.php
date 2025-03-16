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
        Schema::dropIfExists('lms_certifications');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('lms_certifications', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->string('course_name');
            $table->string('grade');
            $table->string('hash');
            $table->string('description')->nullable();
            $table->dateTime('exported_at')->nullable();
            $table->dateTime('issued_at')->nullable();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->on('users')->references('id')->cascadeOnDelete();

            $table->timestamps();
        });
    }
};
