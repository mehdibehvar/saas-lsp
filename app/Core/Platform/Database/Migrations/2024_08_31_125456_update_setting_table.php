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
        DB::statement("
            ALTER TABLE core_settings CHANGE COLUMN type type
                ENUM(
                    'number', 'text', 'textarea', 'json', 'date',
                    'boolean', 'select', 'radio', 'checkbox',
                    'email', 'file', 'enum', 'entity', 'color'
                )
                NOT NULL
        ");
    }

    public function down(): void
    {
        DB::table('core_settings')->where('type','color')->delete();
        DB::statement("
            ALTER TABLE core_settings CHANGE COLUMN type type
                ENUM(
                    'number', 'text', 'textarea', 'json', 'date',
                    'boolean', 'select', 'radio', 'checkbox',
                    'email', 'file', 'enum', 'entity'
                )
                NOT NULL
        ");
    }
};
