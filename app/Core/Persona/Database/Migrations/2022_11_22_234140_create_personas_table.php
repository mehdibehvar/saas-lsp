<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('core_personas', function (Blueprint $table) {
            $table->id();

            $table->string('name', 255);
            $table->string('image', 255)->nullable();
            $table->string('description', 2048);
            $table->json('persona_answers')->nullable();
            $table->unsignedTinyInteger('is_active')->default(0);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('core_personas');
    }
};
