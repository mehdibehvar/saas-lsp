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
        Schema::dropIfExists('core_filter_values');

        Schema::create('core_attribute_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attribute_id');
            $table->string('value_fa');
            $table->string('value_en')->nullable();
            $table->foreign('attribute_id')->on('core_attributes')->references('id')->onDelete('cascade');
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
        Schema::dropIfExists('core_attribute_values');
        Schema::create('core_filter_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filter_id');
            $table->string('value_fa');
            $table->string('value_en')->nullable();
            $table->foreign('filter_id')->on('core_filters')->references('id')->onDelete('cascade');
            $table->timestamps();
        });
    }
};
