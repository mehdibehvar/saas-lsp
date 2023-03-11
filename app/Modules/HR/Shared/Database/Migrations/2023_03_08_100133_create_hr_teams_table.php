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
        Schema::create('hr_teams', function (Blueprint $table) {
            $table->id();

            $table->string('name_fa');
            $table->string('name_en');
            $table->string('icon')->nullable();
            $table->string('color')->nullable();

            $table->unsignedBigInteger('manger_id');
            $table->foreign('manger_id')->on('hr_employees')->references('id')->cascadeOnDelete();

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
        Schema::dropIfExists('hr_teams');
    }
};
