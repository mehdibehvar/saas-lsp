<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{
    public function up()
    {
        Schema::create('marketing_utm_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->string('entity_type', 256);
            $table->unsignedBigInteger('entity_id');

            $table->string('campaign', 256)->nullable()->comment('utm_campaign');
            $table->string('source', 256)->comment('utm_source');
            $table->string('medium', 256)->nullable()->comment('utm_medium');
            $table->string('ip', 32)->nullable();
            $table->string('device', 256)->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('marketing_utm_logs');
    }
};
