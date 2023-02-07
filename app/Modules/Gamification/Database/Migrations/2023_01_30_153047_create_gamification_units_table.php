<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gamification_units', function (Blueprint $table) {
            $table->integerIncrements('id');
            $table->enum('type', ['coin', 'point']);
            $table->string('name_en', 256);
            $table->string('name_fa', 256);
            $table->string('icon_image', 512)->comment('256x256');
            $table->string('icon_code', 4096);
            $table->json('payload')->comment('sound-effect,animation,..');
            $table->json('convert_conditions')->comment('{min:"50", max: "50", type: ["course","cash","..."] }');
            $table->json('transfer_conditions')->comment('{"can_transfer":0|1,... }');
            $table->json('access_for')->nullable()->comment('roles array');
            $table->tinyInteger('is_buyable')->nullable();
            $table->integer('price');
            $table->json('cashable_for')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gamification_units');
    }
};
