<?php

use App\Core\CustomStatus\Enums\CustomStatusPosition;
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
        Schema::create('core_custom_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type');
            $table->string('name_en', 255);
            $table->string('name_fa', 512)->nullable();
            $table->enum('position', array_column(CustomStatusPosition::cases(), 'value'))
                ->default(CustomStatusPosition::Start->value);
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
        Schema::dropIfExists('core_custom_statuses');
    }
};
