<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('core_events', function (Blueprint $table) {
            $table->id();

            $table->string('module', 128);
            $table->string('interface', 256)->index();
            $table->string('event', 256);
            $table->string('name_en', 256);
            $table->string('name_fa', 512);
            $table->json('payload')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('core_events');
    }
};
