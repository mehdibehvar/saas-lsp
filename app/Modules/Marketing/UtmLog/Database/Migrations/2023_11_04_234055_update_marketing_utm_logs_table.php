<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration{
    public function up()
    {
        Schema::table('marketing_utm_logs', function (Blueprint $table) {
            $table->string('campaign', 256)
                ->comment('utm_campaign')
                ->index('marketing_utm_logs_campaign_index')
                ->change();
            $table->string('source', 256)
                ->nullable()
                ->comment('utm_source')
                ->change();
        });
    }

    public function down()
    {
        Schema::table('marketing_utm_logs', function (Blueprint $table) {
            $table->dropIndex('marketing_utm_logs_campaign_index');
            $table->string('campaign', 256)
                ->nullable()
                ->comment('utm_campaign')->change();
            $table->string('source', 256)
                ->comment('utm_source')
                ->change();
        });
    }
};
