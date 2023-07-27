<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('core_auto_actions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')
                ->on('core_events')
                ->references('id')
                ->noActionOnDelete();

            $table->string('entity_type',256)
                ->nullable();
            $table->unsignedBigInteger('entity_id')
                ->nullable();
            $table->index(['entity_type', 'entity_id'], 'auto_actions_entity_type_entity_id_index');

            $table->json('target_actions')->nullable();
            $table->json('condition')->nullable();
            $table->json('payload')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('core_auto_actions');
    }
};
