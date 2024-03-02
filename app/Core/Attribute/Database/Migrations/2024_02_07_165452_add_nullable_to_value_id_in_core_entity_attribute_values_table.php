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
        Schema::table('core_entity_attribute_values', function (Blueprint $table) {
            $table->foreignId('value_id')->nullable(true)->change();
            $table->string('template')->default(AttributeTemplate::Attribute->value);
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
            $table->foreignId('value_id')->nullable(false)->change();
            $table->dropColumn(['template']);
        });
    }
};
