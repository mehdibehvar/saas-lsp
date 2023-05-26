<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('platform_quickbar_links', function (Blueprint $table) {
            $table->boolean('is_external')->default(0)->change();
            $table->boolean('is_custom_link')->default(0)->change();
        });
    }

    public function down()
    {
        Schema::table('platform_quickbar_links', function (Blueprint $table) {
            $table->boolean('is_external')->change();
            $table->boolean('is_custom_link')->change();
        });
    }
};
