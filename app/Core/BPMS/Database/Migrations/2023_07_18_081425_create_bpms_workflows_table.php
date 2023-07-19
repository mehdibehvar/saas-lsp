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

            $table->unsignedBigInteger('workflow_manager')
                ->comment('The only one who can edit workflow + platform owner');
            $table->foreign('workflow_manager')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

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

            $table->json('allowed_initiators')
                ->nullable()->comment('An array of hr_positions: Those who can create a workflow task');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bpms_workflows');
    }
};
