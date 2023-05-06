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
        Schema::create('core_filters', function (Blueprint $table) {
            $table->id();
            $table->string('entity')->nullable();
            $table->string('name_fa');
            $table->string('name_en')->nullable();
            $table->tinyInteger('type')->nullable();
            $table->string('bank_code')->nullable();
            $table->boolean('is_filterable')->default(true);
            $table->boolean('is_active')->default(true);
            $table->text('icon')->nullable();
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
        Schema::dropIfExists('bank_banks');
    }
};
