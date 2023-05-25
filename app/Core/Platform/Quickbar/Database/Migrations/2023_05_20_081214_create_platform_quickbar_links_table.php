<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('platform_quickbar_links', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('icon_id');
            $table->foreign('icon_id')
                ->on('platform_icons')
                ->references('id')
                ->cascadeOnDelete();

            $table->string('title', 512)->nullable();
            $table->string('url', 512);
            $table->unsignedSmallInteger('order')->default(1);
            $table->boolean('is_active')->default(1);
            $table->boolean('is_global')->default(0);
            $table->boolean('is_external')->default(0);
            $table->boolean('is_custom_link')->default(0);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('platform_quickbar_links');
    }
};
