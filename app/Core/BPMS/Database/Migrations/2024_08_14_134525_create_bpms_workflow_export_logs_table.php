<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bpms_workflow_export_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('workflow_export_id');

            $table->timestamp('created_at')->useCurrent();

            $table->foreign('user_id')->on('users')->references('id')->onDelete('cascade');
            $table->foreign('workflow_export_id')->on('bpms_workflow_exports')->references('id')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bpms_workflow_export_logs');
    }
};
