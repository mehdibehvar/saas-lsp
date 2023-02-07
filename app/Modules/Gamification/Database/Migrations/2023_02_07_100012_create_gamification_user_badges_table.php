<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gamification_user_badges', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('from_id')
                ->on('users')
                ->references('id')
                ->onDelete('set null');

            $table->unsignedBigInteger('badge_id')->nullable();
            $table->foreign('badge_id')
                ->on('gamification_badges')
                ->references('id')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gamification_user_badges');
    }
};
