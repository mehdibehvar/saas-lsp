<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lms_assessment_steps', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('assessment_id');
            $table->foreign('assessment_id')->on('lms_assessments')->references('id')->onDelete('cascade');

            $table->unsignedTinyInteger('step')->nullable();
            $table->unsignedBigInteger('item_id')->nullable();
            $table->string('item_type')->nullable();
            $table->unsignedBigInteger('answer_sheet_id')->nullable();
            $table->unsignedTinyInteger('status')->nullable()->default(0);
            $table->unsignedTinyInteger('passed')->default(0);
            $table->unsignedSmallInteger('tries')->default(0);
            $table->dateTime('suspend_to')->nullable();
            $table->dateTime('result_showed_at')->nullable();
            $table->dateTime('result_notified_at')->nullable();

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
        Schema::dropIfExists('lms_assessment_steps');
    }
};
