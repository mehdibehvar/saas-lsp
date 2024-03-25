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
        Schema::create('hr_job_positions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('responsibility')->nullable();
            $table->text('benefit')->nullable();
            $table->text('requirement')->nullable();
            $table->json('city')->nullable();
            $table->string('salary')->nullable();
            $table->json('age')->nullable();
            $table->string('url')->unique();
            $table->date('active_until');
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
        Schema::dropIfExists('hr_job_positions');
    }
};
