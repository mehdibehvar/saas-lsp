<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('platform_icons', function (Blueprint $table) {
            $table->id();
            $table->string('code', 16);
            $table->string('class', 256)->unique();
            $table->json('keywords')->nullable();
            $table->unsignedInteger('use_count')->default(0);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('platform_icons');
    }
};
