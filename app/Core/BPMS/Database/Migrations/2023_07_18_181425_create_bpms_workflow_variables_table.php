<?php

use App\Core\BPMS\Enums\WorkflowVariablesType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::create('bpms_workflow_variables', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('workflow_id');
            $table->foreign('workflow_id')
                ->on('bpms_workflows')
                ->references('id')
                ->noActionOnDelete();

            $table->string('name_en', 256);
            $table->string('name_fa', 512);
            $table->string('description', 2048)->nullable();
            $table->string('validation', 256);

            $table->enum('type', array_column(WorkflowVariablesType::cases(), 'value'));

            $table->boolean('is_key')->default(false);

            $table->json('payload')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bpms_workflow_variables');
    }
};
