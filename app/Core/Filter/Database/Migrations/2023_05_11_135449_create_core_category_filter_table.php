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
        Schema::create('core_category_filter', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filter_id');
            $table->foreignId('category_id');
            $table->foreign('filter_id')->on('core_filters')->references('id')->onDelete('cascade');
            $table->foreign('category_id')->on('core_terms')->references('id')->onDelete('cascade');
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
        Schema::dropIfExists('core_category_filter');
    }
};
