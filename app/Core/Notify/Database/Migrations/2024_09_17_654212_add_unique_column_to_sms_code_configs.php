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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        DB::statement(
            'ALTER TABLE notify_sms_code_configs  ADD unique_code_md5 char(32)
                            AS (MD5(CONCAT(code, ifnull(deleted_at , 0)))) UNIQUE'
        );
    }

    public function down(): void
    {
        Schema::table('notify_sms_code_configs', static function (Blueprint $table): void {
            $table->dropIndex('unique_code_md5');
            $table->dropColumn(['unique_code_md5']);
        });
    }
};
