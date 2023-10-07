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
            $table->boolean('is_default')->default(0)
                ->index('workflow_is_default_index')
                ->after('distribution_plan');
        });
    }

    public function down()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->dropColumn('is_default');
        });
    }
};
