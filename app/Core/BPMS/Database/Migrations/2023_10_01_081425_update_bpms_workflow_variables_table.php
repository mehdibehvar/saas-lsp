<?php

namespace BPM\Database\Migrations;

use App\Core\BPMS\Enums\TaskSource;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::table('bpms_workflow_variables', function (Blueprint $table) {
            $table->boolean('display_in_client_form')->default(false)->after('is_key')->index();
        });
    }

    public function down()
    {
        Schema::table('bpms_workflow_variables', function (Blueprint $table) {
            $table->dropColumn('display_in_client_form');
        });
    }
};
