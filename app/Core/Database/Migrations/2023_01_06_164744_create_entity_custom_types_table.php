<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::create('entity_custom_types', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('creator_id');
            $table->foreign('creator_id')
                ->on('users')
                ->references('id')
                ->onDelete('cascade');

            $table->string('entity', 191)->index();
            $table->string('name_en', 255);
            $table->string('name_fa', 512)->nullable();
            $table->text('description')->nullable();
            $table->json('payload')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('entity_custom_types');
    }
};
