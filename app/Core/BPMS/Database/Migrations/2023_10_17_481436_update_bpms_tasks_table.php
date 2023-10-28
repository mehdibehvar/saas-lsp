<?php

namespace BPM\Database\Migrations;

use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Enums\TaskSource;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::table('bpms_tasks', function (Blueprint $table) {
            $table->unsignedBigInteger('failure_reason_id')
                ->after('user_id')->nullable();
            $table->foreign('failure_reason_id')
                ->on('bpms_workflow_failure_reasons')
                ->references('id')
                ->noActionOnDelete();
        });
    }

    public function down()
    {
        Schema::table('bpms_tasks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('failure_reason_id');
        });
    }
};
