<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use \App\Core\Location\Database\Seeders\CountrySeeder;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('core_entity_attribute_values', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type', 191);
            $table->unsignedBigInteger('entity_id');
            $table->foreignId('attribute_id');
            $table->foreignId('value_id');
            $table->foreign('attribute_id')
                ->on('core_attributes')
                ->references('id')
                ->noActionOnDelete();
            $table->foreign('value_id')
                ->on('core_attribute_values')
                ->references('id')
                ->noActionOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('core_entity_attribute_values');
    }
};
