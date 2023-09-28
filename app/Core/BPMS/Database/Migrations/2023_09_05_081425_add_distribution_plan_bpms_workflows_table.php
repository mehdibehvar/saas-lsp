<?php

use App\Core\BPMS\Enums\WorkflowType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->json('distribution_plan')->nullable()->after('allowed_initiators');
        });
    }

    public function down()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->dropColumn('distribution_plan');
        });
    }
};
