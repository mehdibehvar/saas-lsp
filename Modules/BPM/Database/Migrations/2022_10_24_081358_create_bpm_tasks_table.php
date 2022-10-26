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
        Schema::create('bpm_tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('creator_id')->nullable();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedInteger('workflow_id');
            $table->unsignedInteger('workflow_state_id');
            $table->unsignedTinyInteger('workflow_final_status')->nullable();
            $table->string('source')->nullable();
            $table->unsignedInteger('enrollment_id')->nullable();
            $table->unsignedInteger('product_id')->nullable();
            $table->unsignedTinyInteger('priority')->default(2);
            $table->unsignedTinyInteger('success_probability')->nullable();
            $table->unsignedInteger('cart_id')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->string('full_name', 128)->nullable();
            $table->string('mobile', 16);
            $table->string('email')->nullable();
            $table->string('description', 512)->nullable();
            $table->string('final_type')->nullable();
            $table->dateTime('finalized_at')->nullable();
            $table->string('failure_reason')->nullable();
            $table->unsignedBigInteger('income')->nullable();
            $table->unsignedTinyInteger('satisfaction_rate')->nullable();
            $table->unsignedInteger('awareness_method')->nullable();
            $table->unsignedInteger('seconds_to_win')->nullable();
            $table->unsignedInteger('count_actions_to_win')->nullable();
            $table->dateTime('last_action_date')->nullable();
            $table->dateTime('next_action_date')->nullable();
            $table->dateTime('paid_at')->nullable();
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
