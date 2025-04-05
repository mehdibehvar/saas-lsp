<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('core_jobs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('creator_id');
            $table->foreign('creator_id')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete();

            $table->char('title', 255)->unique();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('core_jobs');
    }
};
