<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('marketing_campaigns', function (Blueprint $table) {
            $table->string('description', 1024)
                ->nullable()
                ->after('landing_url');
        });
    }

    public function down()
    {
        Schema::table('marketing_campaigns', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
