<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gamification_user_gifts', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->unsignedBigInteger('gift_id');
            $table->foreign('gift_id')
                ->on('gamification_gifts')
                ->references('id')
                ->onDelete('cascade');

            $table->unsignedBigInteger('unlock_condition_id')->nullable();
            $table->foreign('unlock_condition_id')
                ->on('gamification_gift_unlock_conditions')
                ->references('id')
                ->onDelete('set null');

            $table->json('payload')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gamification_user_gifts');
    }
};
