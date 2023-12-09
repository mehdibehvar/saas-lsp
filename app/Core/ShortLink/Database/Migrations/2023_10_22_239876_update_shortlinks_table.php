<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('core_shortlinks', function (Blueprint $table) {
            $table->unsignedBigInteger('id', true)->change();

            $table->string('slug', 64)->after('provider_id');
            $table->string('url', 2048)->change();

            $table->unique(['slug', 'domain_id'], 'core_shortlinks_slug_domain_id_unique');
        });
    }

    public function down()
    {
        Schema::table('core_shortlinks', function (Blueprint $table) {
            $table->dropUnique('core_shortlinks_slug_domain_id_unique');

            $table->string('url', 512)->change();
            $table->dropColumn('slug');

            $table->string('id', 32)->change();
        });
    }
};
