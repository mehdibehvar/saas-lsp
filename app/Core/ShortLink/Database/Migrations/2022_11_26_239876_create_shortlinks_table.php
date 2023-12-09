<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('core_shortlinks', function (Blueprint $table) {
            $table->string('id', 32)->primary();
            $table->unsignedBigInteger('provider_id')->unique();
            $table->string('url', 512);
            $table->string('short_url', 255);
            $table->unsignedInteger('domain_id')->nullable();

            $table->string('entity_type')->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();

            $table->unsignedInteger('clicks')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->nullOnDelete();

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
        Schema::dropIfExists('core_shortlinks');
    }
};
