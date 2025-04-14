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
        Schema::create('lms_certifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('enrollment_id');
            $table->unsignedTinyInteger('type');
            $table->unsignedTinyInteger('level');
            $table->unsignedInteger('duration_hours')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('enrollment_id')->on('lms_enrollments')->references('id')->cascadeOnDelete();
            $table->uniqueSoftDeleteBy(['enrollment_id', 'type', 'level'], 'lms_certifications_deleted_at_unix_unique');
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
