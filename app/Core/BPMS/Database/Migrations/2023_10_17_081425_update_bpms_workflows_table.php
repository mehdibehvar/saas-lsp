<?php

namespace BPM\Database\Migrations;

use App\Core\BPMS\Enums\TaskSource;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->boolean('merge_finals_in_one_column')
                ->default(false)
                ->after('is_default');
        });
    }

    public function down()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->dropColumn('merge_finals_in_one_column');
        });
    }
};
