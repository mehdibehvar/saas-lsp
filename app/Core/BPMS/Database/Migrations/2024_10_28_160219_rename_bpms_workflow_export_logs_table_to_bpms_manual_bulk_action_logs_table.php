<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bpms_workflow_export_logs', static function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['workflow_export_id']);
            $table->renameColumn('workflow_export_id', 'manual_bulk_action_id');
        });

        Schema::rename('bpms_workflow_export_logs', 'bpms_manual_bulk_action_logs');

        Schema::table('bpms_manual_bulk_action_logs', static function (Blueprint $table): void {
            $table->foreign('user_id')->on('users')->references('id')->onDelete('cascade');
            $table->foreign('manual_bulk_action_id')->on('bpms_manual_bulk_actions')->references('id')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bpms_manual_bulk_action_logs', static function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['manual_bulk_action_id']);
            $table->renameColumn('manual_bulk_action_id', 'workflow_export_id');
        });

        Schema::rename('bpms_manual_bulk_action_logs', 'bpms_workflow_export_logs');

        Schema::table('bpms_workflow_export_logs', static function (Blueprint $table): void {
            $table->foreign('user_id')->on('users')->references('id')->onDelete('cascade');
            $table->foreign('workflow_export_id')->on('bpms_workflow_export_logs')->references('id')->onDelete('cascade');
        });
    }
};
