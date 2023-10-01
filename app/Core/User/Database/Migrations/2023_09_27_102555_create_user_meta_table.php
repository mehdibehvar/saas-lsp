<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up()
    {
        Schema::create('user_metas', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->string('meta_key', 256)->index();
            $table->text('meta_value');
            $table->unsignedSmallInteger('type')->index()
                ->comment('value 1 is user settings.');

            $table->timestamps();

            $table->unique(['user_id', 'meta_key']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_metas');
    }
};
