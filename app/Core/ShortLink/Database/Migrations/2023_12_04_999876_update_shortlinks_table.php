<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('core_shortlinks', function (Blueprint $table) {
            $table->dropColumn('clicks');

            $table->dropUnique('core_shortlinks_provider_id_unique');
            $table->renameColumn('provider_id', 'provider_id');
            $table->unique('provider_id', 'core_shortlinks_provider_id_unique');
        });
    }

    public function down()
    {
        Schema::table('core_shortlinks', function (Blueprint $table) {
            $table->unsignedInteger('clicks')->default(0)
                ->after('entity_id');

            $table->dropUnique('core_shortlinks_provider_id_unique');
            $table->renameColumn('provider_id', 'provider_id');
            $table->unique('provider_id', 'core_shortlinks_provider_id_unique');
        });
    }
};
