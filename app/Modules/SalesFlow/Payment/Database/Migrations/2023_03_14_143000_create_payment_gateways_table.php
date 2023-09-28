<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('salesflow_payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name_en', 128)->nullable();
            $table->string('name_fa', 256)->nullable();
            $table->string('driver', 64)->index();
            $table->unsignedTinyInteger('is_active')->nullable();
            $table->unsignedTinyInteger('is_default')->nullable();

            $table->json('auth_info');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('salesflow_payment_gateways');
    }
};
