<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up()
    {
        Schema::table('bpms_workflows', static function (Blueprint $table): void {
            $table->text('welcome_message')
                ->after('name_fa');
        });

    }

    public function down()
    {
        Schema::table('bpms_workflows', static function (Blueprint $table): void {
            $table->dropColumn('welcome_message');
        });
    }
};
