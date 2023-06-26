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
        Schema::create('bpms_subtasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('bpm_task_id');
            $table->tinyInteger('type');
            $table->string('result', 4096)->nullable();
            $table->boolean('is_done')->default(true);
            $table->unsignedBigInteger('current_workflow_state')->nullable();
            $table->unsignedBigInteger('next_workflow_state')->nullable();
            $table->unsignedTinyInteger('satisfaction_rate')->nullable();
            $table->dateTime('deadline')->nullable();
            $table->dateTime('next_action_date')->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('bpm_actions');
    }
};
