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
        Schema::create('hr_employees', function (Blueprint $table) {
            $table->id();

            $table->json('infos')->nullable();
            $table->string('full_name');
            $table->json('competency_items')->nullable();
            $table->unsignedBigInteger('salary');
            $table->enum('contract_type', ['full_time', 'part_time', 'freelancing']);
            $table->text('description')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->enum('status', ['test', 'hired', 'exited']);

            $table->unsignedBigInteger('supervisor_employee_id')->nullable();
            $table->foreign('supervisor_employee_id')->on('hr_employees')->references('id')->cascadeOnDelete();

            $table->unsignedBigInteger('team_id')->nullable();
            $table->foreign('team_id')->on('hr_teams')->references('id')->cascadeOnDelete();

            $table->unsignedBigInteger('position_id');
            $table->foreign('position_id')->on('hr_positions')->references('id')->cascadeOnDelete();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->on('users')->references('id')->cascadeOnDelete();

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
        Schema::dropIfExists('hr_employees');
    }
};
