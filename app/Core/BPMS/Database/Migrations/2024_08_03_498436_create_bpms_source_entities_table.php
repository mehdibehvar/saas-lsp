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
        Schema::create('bpms_source_entities', static function (Blueprint $table): void {
            $table->unsignedBigInteger('task_id');
            $table->foreign('task_id', 'bpms_source_entities_task_id')
                ->on('bpms_tasks')
                ->references('id')
                ->noActionOnDelete()
            ;

            $table->string('entity_type', 64);
            $table->unsignedBigInteger('entity_id');

            $table->primary(['task_id', 'entity_type', 'entity_id'], 'bpms_source_entities_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bpms_source_entities');
    }
};
