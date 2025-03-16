<?php

namespace BPM\Database\Migrations;

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration{
    public function up()
    {
        DB::table('bpms_workflows')
            ->where('type', '=', 'crm')
            ->update(['type' => 'care']);

        DB::table('bpms_workflows')
            ->where('type', '=', 'sale')
            ->update(['type' => 'sales']);

        DB::table('bpms_workflows')
            ->whereIn('type', ['task', 'project'])
            ->update(['type' => 'general']);
    }

    public function down()
    {
        DB::table('bpms_workflows')
            ->where('type', '=', 'care')
            ->update(['type' => 'crm']);

        DB::table('bpms_workflows')
            ->where('type', '=', 'sales')
            ->update(['type' => 'sale']);

        DB::table('bpms_workflows')
            ->where('type', '=', 'general')
            ->update(['type' => 'task']);
    }
};
