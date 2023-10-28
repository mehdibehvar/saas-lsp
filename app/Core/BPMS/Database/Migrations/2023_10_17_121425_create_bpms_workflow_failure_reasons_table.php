<?php

namespace BPM\Database\Migrations;

use App\Core\BPMS\Enums\TaskSource;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::create('bpms_workflow_failure_reasons', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('workflow_id');
            $table->foreign('workflow_id')
                ->on('bpms_workflows')
                ->references('id')
                ->noActionOnDelete();

            $table->string('reason', 2048);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bpms_workflow_failure_reasons');
    }
};
