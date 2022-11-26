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
        Schema::create('action_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->string('entity_type', 191);
            $table->unsignedBigInteger('entity_id');
            $table->index([
                              'entity_type',
                              'entity_id',
                          ], 'mentor_entity_type_entity_id_index');

            $table->enum('action', ['like', 'rate', 'bookmark', 'login']);
            $table->tinyInteger('value')->nullable();
            // ip, device, os, deviceType, screenSize, ...
            $table->json('info')->nullable();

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
        Schema::dropIfExists('action_logs');
    }
};
