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
        Schema::create('lms_career_paths', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('name_fa');
            $table->string('name_en');
            $table->text('description')->nullable();
            $table->boolean('is_template');

            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->on('users')->references('id')->onDelete('cascade');

            $table->unsignedBigInteger('parent_id')->nullable();
            $table->json('notes')->nullable();
            $table->unsignedSmallInteger('days_to_complete');
            $table->json('meta')->nullable();

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')->on('users')->references('id')->onDelete('cascade');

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
        Schema::dropIfExists('lms_career_paths');
    }
};
