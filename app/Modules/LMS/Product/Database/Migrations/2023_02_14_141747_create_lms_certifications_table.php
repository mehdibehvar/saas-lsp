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
            $table->foreign('user_id')->on('users')->references('id')->onDelete('cascade');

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
        Schema::dropIfExists('lms_certifications');
    }
};
