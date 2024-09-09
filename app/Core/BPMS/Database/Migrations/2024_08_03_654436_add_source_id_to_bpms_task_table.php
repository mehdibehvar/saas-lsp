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

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::table('bpms_tasks', static function (Blueprint $table): void {
            $table->unsignedBigInteger('source_id')
                ->nullable()
                ->after('user_id')
            ;
            $table->foreign('source_id', 'bpms_task_source_id')
                ->on('bpms_task_sources')
                ->references('id')
                ->noActionOnDelete()
            ;
        });
    }

    public function down(): void
    {
        Schema::table('bpms_tasks', static function (Blueprint $table): void {
            $table->dropForeign('bpms_task_source_id');
            $table->dropColumn('source_id');
        });
    }
};
