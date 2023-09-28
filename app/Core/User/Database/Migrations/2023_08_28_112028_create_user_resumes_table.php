<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_resumes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->enum('type', ['teacher', 'mentor', 'user']);
            $table->unsignedTinyInteger('status')->nullable();
            $table->string('banner_url')->nullable();
            $table->string('full_name')->nullable();
            $table->string('position')->nullable();
            $table->text('description')->nullable();
            $table->json('experiences')->nullable();
            $table->json('languages')->nullable();
            $table->json('education')->nullable();
            $table->json('skills')->nullable();
            $table->json('courses')->nullable();
            $table->json('certifications')->nullable();
            $table->json('portfolio')->nullable();
            $table->json('contact_info')->nullable();
            $table->json('social_info')->nullable();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();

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
        Schema::dropIfExists('user_resumes');
    }
};
