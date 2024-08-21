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
        Schema::table('bpms_workflow_states', static function (Blueprint $table): void {
            $table->dropColumn('allowed_owners');
        });
    }

    public function down(): void
    {
        Schema::table('bpms_workflow_states', static function (Blueprint $table): void {
            $table->json('allowed_owners')
                ->nullable()
                ->comment('An array of hr_positions: Persons who can own a task')
                ->after('payload')
            ;
        });
    }
};
