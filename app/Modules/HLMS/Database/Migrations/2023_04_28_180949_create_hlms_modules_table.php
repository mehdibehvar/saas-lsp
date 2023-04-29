<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hlms_modules', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('course_id');
            $table->foreign('course_id')
                ->on('hlms_courses')
                ->references('id')
                ->cascadeOnDelete();

            $table->string('name_fa', 512);
            $table->string('name_en', 256);
            $table->text('description')->nullable();
            $table->integer('order');
            $table->boolean('is_active')->default(false);
            $table->json('payload')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hlms_modules');
    }
};
