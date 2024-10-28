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
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement(
            'ALTER TABLE bpms_workflow_ordinations ADD CONSTRAINT check_user_or_position_workflow_ordinations
                    CHECK (user_id IS NOT NULL OR position_id IS NOT NULL)'
        );
    }

    public function down(): void
    {
        DB::statement(
            'ALTER TABLE bpms_workflow_ordinations DROP CONSTRAINT check_user_or_position_workflow_ordinations'
        );
    }
};
