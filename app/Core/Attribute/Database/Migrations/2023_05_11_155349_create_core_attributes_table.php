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
        Schema::dropIfExists('core_attribute_values');
        Schema::dropIfExists('core_attributes');
        Schema::create('core_attributes', function (Blueprint $table) {
            $table->id();
            $table->enum('entity', ['shop_product', 'rs_file', 'cms_post'])->nullable();
            $table->string('name_fa');
            $table->string('name_en')->nullable();
            $table->enum('type', ['text', 'textarea', 'select', 'checkbox', 'switch', 'number', 'datetime', 'color'])->nullable();
            $table->boolean('is_filterable')->default(true);
            $table->boolean('is_active')->default(true);
            $table->string('icon')->nullable();
            $table->boolean('is_important')->default(false);
            $table->integer('sort_order')->nullable();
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
        Schema::dropIfExists('core_attributes');
        Schema::create('core_filters', function (Blueprint $table) {
            $table->id();
            $table->enum('entity', ['shop_product', 'rs_file', 'cms_post'])->nullable();
            $table->string('name_fa');
            $table->string('name_en')->nullable();
            $table->enum('type', ['text', 'textarea', 'select', 'checkbox', 'switch', 'number', 'datetime', 'color'])->nullable();
            $table->boolean('is_filterable')->default(true);
            $table->boolean('is_active')->default(true);
            $table->string('icon')->nullable();
            $table->boolean('is_important')->default(false);
            $table->integer('sort_order')->nullable();
            $table->timestamps();
        });
    }
};
