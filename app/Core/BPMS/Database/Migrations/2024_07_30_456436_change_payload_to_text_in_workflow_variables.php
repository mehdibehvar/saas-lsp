<?php

namespace BPM\Database\Migrations;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Enums\FollowupType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up()
    {
        Schema::table('bpms_workflow_variables', static function (Blueprint $table): void {
            $table->text('payload')
                ->nullable()
                ->change();
        });

    }

    public function down()
    {
        Schema::table('bpms_workflow_variables', static function (Blueprint $table): void {
            $table->json('payload')
                ->nullable()
                ->change();
        });
    }
};
