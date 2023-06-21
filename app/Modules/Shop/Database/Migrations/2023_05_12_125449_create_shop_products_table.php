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
        Schema::create('shop_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable();
            $table->foreignId('brand_id')->nullable();
            $table->string('slug')->index();
            $table->string('title_fa')->index();
            $table->string('title_en')->nullable()->index();
            $table->enum('status',['draft','onsale','hide'])->default('draft');
            $table->text('short_description')->nullable();
            $table->text('long_description')->nullable();
            $table->json('recommended_products')->nullable();  // array of shop_product_ids
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('shop_products');
    }
};
