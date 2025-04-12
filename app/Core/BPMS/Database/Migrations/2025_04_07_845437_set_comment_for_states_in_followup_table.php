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
            $table->unsignedBigInteger('before_state_id')
                ->nullable()
                ->comment('وضعیت قبلی تسک')
                ->change();
            $table->unsignedBigInteger('current_state_id')
                ->nullable()
                ->comment('وضعیت فعلی تسک')
                ->change();
        });
    }

    public function down()
    {
        Schema::table('bpms_followups', function (Blueprint $table) {
            $table->unsignedBigInteger('before_state_id')
                ->nullable()
                ->comment('')
                ->change();
            $table->unsignedBigInteger('current_state_id')
                ->nullable()
                ->comment('')
                ->change();
        });
    }
};
