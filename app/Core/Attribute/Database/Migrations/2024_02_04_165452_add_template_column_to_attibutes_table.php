<?php

use App\Core\Attribute\Enums\AttributeTemplate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('core_attributes', function (Blueprint $table) {
            $table
                ->string('template')
                ->default(AttributeTemplate::Attribute->value)
                ->after('is_important');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('core_attributes', function (Blueprint $table) {
            $table->dropColumn([
                'template',
            ]);
        });
    }
};
