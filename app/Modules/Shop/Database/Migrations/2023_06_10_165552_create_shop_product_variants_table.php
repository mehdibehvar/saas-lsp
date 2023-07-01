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
        Schema::create('shop_product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id');
            $table->foreignId('attribute_id');
            $table->foreignId('attribute_value_id');
            $table->decimal('price', 10)->default(0);
            $table->decimal('price_percent', 10)->default(0);
            $table->bigInteger('inventory')->default(1);
            $table->bigInteger('min_buy')->default(1);
            $table->bigInteger('max_buy')->default(1);
            $table->timestamps();
            $table->foreign('product_id')
                ->on('shop_products')
                ->references('id')
                ->cascadeOnDelete();
            $table->foreign('attribute_id')
                ->on('core_attributes')
                ->references('id')
                ->cascadeOnDelete();
            $table->foreign('attribute_value_id')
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
        Schema::dropIfExists('shop_product_variants');
    }
};
