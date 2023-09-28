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
        Schema::table('core_attribute_values', function (Blueprint $table) {
            $table->string('color_code')->nullable()->after('value_en');
            $table->string('class_icon')->nullable()->after('value_en');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('core_attribute_values', function (Blueprint $table) {
            $table->dropColumn([
                'color_code',
                'class_icon',
            ]);
        });
    }
};
