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

            $table->string('alias', 64)
                ->index()->after('zaya_id');

            $table->string('url', 2048)->change();
        });
    }

    public function down()
    {
        Schema::table('core_shortlinks', function (Blueprint $table) {
            $table->string('url', 512)->change();
            $table->dropColumn('alias');

            $table->dropColumn('id');
        });

        Schema::table('core_shortlinks', function (Blueprint $table) {
            $table->string('id', 32)->primary()->first();
        });
    }
};
