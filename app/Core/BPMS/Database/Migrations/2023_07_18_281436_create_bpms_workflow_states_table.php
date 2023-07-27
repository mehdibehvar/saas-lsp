<?php

namespace BPM\Database\Migrations;

use App\Core\BPMS\Enums\StatePosition;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::dropIfExists('bpms_workflow_states');

        Schema::create('bpms_workflow_states', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('workflow_id');
            $table->foreign('workflow_id')
                ->on('bpms_workflows')
                ->references('id')
                ->noActionOnDelete();

            $table->enum('position', array_column(StatePosition::cases(), 'value'))
                ->default(StatePosition::Start->value);

            $table->string('name_en', 256);
            $table->string('name_fa', 512);
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('max_duration')
                ->nullable()->comment('in second');
            $table->unsignedInteger('order');
            $table->text('docs')->nullable();

            $table->json('payload')->nullable()
                ->comment('color, icon, css classes, ...');
            $table->json('allowed_owners')
                ->nullable()->comment('An array of hr_positions: Persons who can own a task');
            $table->json('failure_reasons')->nullable();
            $table->boolean('has_success_probability')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bpms_workflow_states');
    }
};
