<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gamification_gift_unlock_conditions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('gift_id');
            $table->foreign('gift_id')
                ->on('gamification_gifts')
                ->references('id')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')
                ->on('core_events')
                ->references('id')
                ->cascadeOnDelete();

            $table->string('title', 512);
            $table->json('condition')->nullable();
            $table->string('user_id_column', 128);
            $table->integer('priority')->nullable();

            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gamification_gift_unlock_conditions');
    }
};
