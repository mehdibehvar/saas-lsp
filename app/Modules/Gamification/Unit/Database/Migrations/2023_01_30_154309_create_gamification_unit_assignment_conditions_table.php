<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gamification_unit_assignment_conditions', function (Blueprint $table) {
            $table->integerIncrements('id');

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')
                ->on('gamification_units')
                ->references('id')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')
                ->on('core_events')
                ->references('id')
                ->cascadeOnDelete();

            $table->string('user_id_column', 128)->nullable();
            $table->integer('count')->nullable();
            $table->integer('priority')->nullable();
            $table->json('condition')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gamification_unit_assignment_conditions');
    }
};
