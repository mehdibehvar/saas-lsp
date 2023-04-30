<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hlms_sections', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('lesson_id');
            $table->foreign('lesson_id')
                ->on('hlms_lessons')
                ->references('id')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('exam_id')->nullable();
            // TODO: set foreign key for exam_id
            //$table->foreign('exam_id')
            //    ->on('exam_table')
            //    ->references('id')
            //    ->cascadeOnDelete();

            $table->string('name_fa', 512);
            $table->string('name_en', 256);
            $table->text('content')->nullable();
            $table->json('video')->nullable()->comment('url,duration');
            $table->integer('order');
            $table->boolean('is_active')->default(false);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hlms_sections');
    }
};
