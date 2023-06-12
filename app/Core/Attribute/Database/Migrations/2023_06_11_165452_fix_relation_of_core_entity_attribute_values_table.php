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
        Schema::table('core_entity_attribute_values', function (Blueprint $table) {
            $table->dropForeign('core_entity_attribute_values_attribute_id_foreign');
            $table->dropForeign('core_entity_attribute_values_value_id_foreign');
            $table->foreign('attribute_id')
                ->on('core_attributes')
                ->references('id')
                ->cascadeOnDelete();
            $table->foreign('value_id')
                ->on('core_attribute_values')
                ->references('id')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('core_entity_attribute_values', function (Blueprint $table) {
            $table->dropForeign('core_entity_attribute_values_attribute_id_foreign');
            $table->dropForeign('core_entity_attribute_values_value_id_foreign');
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
};
