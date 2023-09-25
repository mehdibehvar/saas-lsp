<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('lsp_dashboard_widgets', function (Blueprint $table) {
            $table->unsignedBigInteger('dashboard_id');
            $table->foreign('dashboard_id')
                ->on('lsp_dashboards')
                ->references('id')
                ->noActionOnDelete();

            $table->unsignedBigInteger('widget_id');
            $table->foreign('widget_id')
                ->on('lsp_widgets')
                ->references('id')
                ->noActionOnDelete();

            $table->timestamp('created_at')->useCurrent();

            $table->primary(['dashboard_id', 'widget_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('lsp_dashboard_widgets');
    }
};
