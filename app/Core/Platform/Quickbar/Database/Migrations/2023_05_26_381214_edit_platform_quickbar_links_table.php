<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('platform_quickbar_links', function (Blueprint $table) {
            $table->string('icon_class', 256)->after('user_id');
        });

        Schema::table('platform_quickbar_links', function (Blueprint $table) {
            DB::update(
                'UPDATE platform_quickbar_links links
                        left join platform_icons icons
                        ON icons.id = links.icon_id
                        set links.icon_class = icons.class'
            );
            $table->dropConstrainedForeignId('icon_id');
        });
    }

    public function down()
    {
        Schema::table('platform_quickbar_links', function (Blueprint $table) {
            $table->unsignedBigInteger('icon_id')->after('user_id');
        });

        Schema::table('platform_quickbar_links', function (Blueprint $table) {
            DB::update(
                'UPDATE platform_quickbar_links links
                        left join platform_icons icons
                        ON icons.class = links.icon_class
                        set links.icon_id = icons.id'
            );
            $table->dropColumn('icon_class');
        });
    }
};
