<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('bi_dashboards', function (Blueprint $table) {
            $table->id();

            $table->string('slug', 256)->unique();
            $table->string('name_fa', 512);
            $table->string('name_en', 256);

            $table->unsignedInteger('order')->index();
            $table->boolean('is_active')->default(0);

            $table->json('allowed_roles');
            $table->json('allowed_users');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bi_dashboards');
    }
};
