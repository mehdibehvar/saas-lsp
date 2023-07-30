<?php

use App\Core\BPMS\Enums\WorkflowType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->dropColumn('workflow_managers');

            $table->unsignedBigInteger('workflow_manager')->nullable()
                ->comment('مدیر فرایند')->after('created_by');
            $table->foreign('workflow_manager')
                ->on('users')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('created_by')->comment('ایجاد کننده فرایند')->change();
        });
    }

    public function down()
    {
        Schema::table('bpms_workflows', function (Blueprint $table) {
            $table->dropConstrainedForeignId('workflow_manager');

            $table->json('workflow_managers')->nullable()->after('allowed_initiators')
                ->comment('An array of hr_positions: Those who can manage a workflow task');

            $table->unsignedBigInteger('created_by')->change();
        });
    }
};
