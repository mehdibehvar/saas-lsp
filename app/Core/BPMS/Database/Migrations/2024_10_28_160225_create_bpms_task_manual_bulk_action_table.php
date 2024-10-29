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
        Schema::create('bpms_task_manual_bulk_action', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('task_id');
            $table->foreignId('manual_bulk_action_id');

            $table->timestamp('created_at')->useCurrent();

            $table->foreign('task_id')->on('bpms_tasks')->references('id')->onDelete('cascade');
            $table->foreign('manual_bulk_action_id')->on('bpms_manual_bulk_actions')->references('id')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bpms_task_manual_bulk_action');
    }
};
