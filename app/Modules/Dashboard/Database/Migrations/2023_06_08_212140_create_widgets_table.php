<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('dashboard_widgets', function (Blueprint $table) {
            $table->id();

            $table->string('slug', 256)->unique();
            $table->string('title', 512);

            $table->json('allowed_roles');
            $table->json('allowed_users')->nullable();
            $table->json('required_modules');

            $table->smallInteger('order')->unsigned()->default(1);
            $table->boolean('is_active')->default(0);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('dashboard_widgets');
    }
};
