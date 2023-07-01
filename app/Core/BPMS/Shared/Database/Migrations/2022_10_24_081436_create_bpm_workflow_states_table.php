<?php

namespace BPM\Shared\Database\Migrations;

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bpms_workflow_states', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('workflow_id');
            $table->string('name_en');
            $table->string('name_fa');
            $table->string('color');
            $table->string('icon');
            $table->string('css_classes');
            $table->unsignedInteger('position_status');
            $table->json('allowed_owners')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('actions')->nullable();
            $table->unsignedBigInteger('timeout')->nullable()->comment('in second');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bpm_workflow_states');
    }
};
