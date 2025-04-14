<?php

namespace BPM\Database\Migrations;

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration{
    public function up()
    {
        Schema::table('bpms_followups', function (Blueprint $table) {
            $table->renameColumn('current_state_id', 'before_state_id');
            $table->renameColumn('next_state_id', 'current_state_id');
        });
    }

    public function down()
    {
        Schema::table('bpms_followups', function (Blueprint $table) {
            $table->renameColumn('current_state_id', 'next_state_id');
            $table->renameColumn('before_state_id', 'current_state_id');
        });
    }
};
