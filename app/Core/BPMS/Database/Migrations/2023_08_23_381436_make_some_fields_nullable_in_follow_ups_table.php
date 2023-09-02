<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::table('bpms_followups', function (Blueprint $table) {
            $table->unsignedBigInteger('current_state_id')->nullable()->change();
            $table->unsignedBigInteger('next_state_id')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('bpms_followups', function (Blueprint $table) {
            $table->unsignedBigInteger('current_state_id')->change();
            $table->unsignedBigInteger('next_state_id')->change();
        });
    }
};
