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
            $table->unsignedInteger('max_delayed')
                ->default(0)
                ->comment('In seconds')
                ->after('has_success_probability')
            ;

            $table->unsignedSmallInteger('delayed_action_type')
                ->nullable()
                ->comment('1 => refer to manager')
                ->after('max_delayed')
            ;
        });
    }

    public function down(): void
    {
        Schema::table('bpms_workflow_states', static function (Blueprint $table): void {
            $table->dropColumn(['max_delayed', 'delayed_action_type']);
        });
    }
};
