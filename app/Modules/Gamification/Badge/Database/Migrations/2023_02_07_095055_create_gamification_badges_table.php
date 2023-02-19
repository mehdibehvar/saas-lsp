<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gamification_badges', function (Blueprint $table) {
            $table->id();

            $table->string('name_en', 256)->index();
            $table->string('name_fa', 512);
            $table->string('icon_image', 512);
            $table->string('icon_code', 4096);
            $table->boolean('is_active')->default(false)->index();

            $table->string('badge_group', 256);
            $table->integer('order_in_group');

            $table->json('assignment_conditions')->nullable()
                ->comment('[ {unit:8, count:100}, {unit:9, count:200}, ]');
            $table->json('payload')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gamification_badges');
    }
};
