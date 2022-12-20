<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bpm_workflows', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['sale', 'process', 'work', 'automation', 'general'])->default('general');
            $table->string('name_en');
            $table->string('name_fa');
            $table->json('properties')->nullable();
            $table->json('allowed_roles')->nullable();
            $table->json('allowed_initiators')->nullable();
            $table->json('vars')->nullable();
            $table->json('reports')->nullable();
            $table->unsignedBigInteger('deadline')->nullable()->comment('in second');
            $table->unsignedInteger('created_by');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bpm_workflows');
    }
};
