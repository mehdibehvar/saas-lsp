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
        Schema::create('bpms_tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('creator_id')->nullable();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedInteger('workflow_id');
            $table->unsignedInteger('workflow_state_id');
            $table->unsignedTinyInteger('workflow_final_status')->nullable();
            $table->string('source')->nullable();
            $table->string('entity_type');
            $table->unsignedBigInteger('entity_id');
            $table->unsignedTinyInteger('priority')->default(2);
            $table->unsignedTinyInteger('success_probability')->nullable();
            $table->json('meta')->nullable();
            $table->json('vars')->nullable();
            $table->unsignedBigInteger('income')->nullable();
            $table->json('waiting_for')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->string('full_name', 128)->nullable();
            $table->string('mobile', 16);
            $table->string('email')->nullable();
            $table->string('description', 512)->nullable();
            $table->string('final_type')->nullable();
            $table->dateTime('finalized_at')->nullable();
            $table->string('failure_reason')->nullable();
            $table->unsignedInteger('awareness_method')->nullable();
            $table->dateTime('deadline')->nullable();
            $table->dateTime('current_state_deadline')->nullable();
            $table->dateTime('last_action_date')->nullable();
            $table->dateTime('next_action_date')->nullable();
            $table->dateTime('paid_at')->nullable();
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
        Schema::dropIfExists('bpm_tasks');
    }
};
