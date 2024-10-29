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
        Schema::table('bpms_workflow_exports', static function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['workflow_id']);
        });

        Schema::rename('bpms_workflow_exports', 'bpms_manual_bulk_actions');

        Schema::table('bpms_manual_bulk_actions', static function (Blueprint $table): void {
            $table->foreign('user_id')->on('users')->references('id')->onDelete('cascade');
            $table->foreign('workflow_id')->on('bpms_workflows')->references('id')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bpms_manual_bulk_actions', static function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['workflow_id']);
        });

        Schema::rename('bpms_manual_bulk_actions', 'bpms_workflow_exports');

        Schema::table('bpms_workflow_exports', static function (Blueprint $table): void {
            $table->foreign('user_id')->on('users')->references('id')->onDelete('cascade');
            $table->foreign('workflow_id')->on('bpms_workflows')->references('id')->onDelete('cascade');
        });
    }
};
