<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('core_shortlinks', function (Blueprint $table) {
            $table->dropColumn('id');
        });

        Schema::table('core_shortlinks', function (Blueprint $table) {
            $table->id()->first();
            $table->string('alias', 64)->after('zaya_id');
            $table->string('url', 2048)->change();

            $table->unique(['alias', 'domain_id'], 'core_shortlinks_alias_domain_id_unique');
        });
    }

    public function down()
    {
        Schema::table('core_shortlinks', function (Blueprint $table) {
            $table->dropUnique('core_shortlinks_alias_domain_id_unique');

            $table->string('url', 512)->change();
            $table->dropColumn('alias');

            $table->dropColumn('id');
        });

        Schema::table('core_shortlinks', function (Blueprint $table) {
            $table->string('id', 32)->primary()->first();
        });
    }
};
