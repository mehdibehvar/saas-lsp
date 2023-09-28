<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('platform_quickbar_links', function (Blueprint $table) {
            $table->unsignedSmallInteger('order')->default(1)->change();

            $table->boolean('is_external')->after('is_global');
            $table->boolean('is_custom_link')->after('is_global');
        });
    }

    public function down()
    {
        Schema::table('platform_quickbar_links', function (Blueprint $table) {
            $table->unsignedSmallInteger('order')->change();

            $table->dropColumn(['is_external', 'is_custom_link']);
        });
    }
};
