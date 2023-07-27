<?php

use App\Core\BPMS\Enums\WorkflowType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::dropIfExists('bpms_workflows');

        Schema::create('bpms_workflows', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->enum('type', array_column(WorkflowType::cases(), 'value'));
            $table->string('name_en', 256);
            $table->string('name_fa', 512);
            $table->unsignedBigInteger('max_duration')
                ->nullable()->comment('in second');

            $table->json('allowed_initiators')->nullable()
                ->comment('An array of hr_positions: Those who can create a workflow task');
            $table->json('workflow_managers')->nullable()
                ->comment('An array of hr_positions: Those who can manage a workflow task');
            $table->json('failure_reasons')->nullable();
            $table->boolean('has_success_probability')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bpms_workflows');
    }
};
